<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestionOption;
use App\Models\Major;
use App\Models\RecommendationResult;

class RecommendationController extends Controller
{
    /**
     * احتساب نتائج التوصيات بناءً على إجابات الاستبيان وتخزين أعلى 3 تخصصات
     */
    public function generate(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $userId = $user->id;

        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        if ($responses->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على أي إجابات استبيان للمستخدم.'
            ], 400);
        }

        $studentFamilyScores = [];
        $questionIds = $responses->pluck('question_id')->unique()->values()->all();

        foreach ($responses as $resp) {
            if (!$resp->selectedOption || empty($resp->selectedOption->option_value)) {
                continue;
            }

            $weights = json_decode($resp->selectedOption->option_value, true);
            if (!is_array($weights)) {
                continue;
            }

            foreach ($weights as $familyCode => $score) {
                $studentFamilyScores[$familyCode] = ($studentFamilyScores[$familyCode] ?? 0) + (float) $score;
            }
        }

        $maxFamilyScores = [];

        if (!empty($questionIds)) {
            $optionRows = SurveyQuestionOption::whereIn('question_id', $questionIds)
                ->select('question_id', 'option_value')
                ->get();

            foreach ($optionRows as $option) {
                if (empty($option->option_value)) {
                    continue;
                }

                $weights = json_decode($option->option_value, true);
                if (!is_array($weights)) {
                    continue;
                }

                foreach ($weights as $familyCode => $weight) {
                    $maxFamilyScores[$familyCode] = ($maxFamilyScores[$familyCode] ?? 0) + (float) $weight;
                }
            }
        }

        $familyPercentages = [];
        foreach ($studentFamilyScores as $familyCode => $score) {
            $maxScore = $maxFamilyScores[$familyCode] ?? 0;
            if ($maxScore > 0) {
                $familyPercentages[$familyCode] = round(min(100.00, ($score / $maxScore) * 100), 2);
            }
        }

        if (empty($familyPercentages)) {
            return response()->json([
                'status' => 'error',
                'message' => 'تعذر احتساب النسبة المئوية للميول الأكاديمية.'
            ], 422);
        }

        $majors = Major::whereIn('family_code', array_keys($familyPercentages))
            ->select([
                'id', 'title', 'family_code', 'description', 'min_high_school_score',
                'total_credit_hours', 'credit_hour_fee', 'cover_image', 'deanship_id',
                'faculty_id', 'trait_analytical', 'trait_technical', 'trait_creative',
                'trait_practical', 'trait_communicative', 'trait_leadership',
                'trait_humanitarian', 'trait_precision', 'family_group',
            ])
            ->with(['deanship:id,name', 'faculty:id,name'])
            ->get();

        $scoredMajors = $majors->map(function ($major) use ($familyPercentages) {
            $major->match_pct = $familyPercentages[$major->family_code] ?? 0;
            return $major;
        })->sortByDesc('match_pct')->values();

        $top3Majors = $scoredMajors->take(3);

        DB::transaction(function () use ($userId, $top3Majors) {
            RecommendationResult::where('user_id', $userId)->delete();

            foreach ($top3Majors as $major) {
                RecommendationResult::create([
                    'user_id' => $userId,
                    'major_id' => $major->id,
                    'match_percentage' => $major->match_pct,
                    'ai_feedback' => "بناءً على إجاباتك في الاستبيان، أظهرت نسبة توافق {$major->match_pct}% مع مجال {$major->title}.",
                ]);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'تم احتساب التوصيات بنجاح 🚀',
            'total_recommendations' => $top3Majors->count(),
        ]);
    }

    /**
     * إرجاع أفضل 3 توصيات حالية للطالب الموثّق لعرضها في صفحة النتائج
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $results = RecommendationResult::where('user_id', $user->id)
            ->with(['major.deanship', 'major.faculty'])
            ->orderBy('match_percentage', 'desc')
            ->get();

        $latestResponse = StudentSurveyResponse::where('user_id', $user->id)
            ->latest('created_at')
            ->first(['created_at']);

        $answeredQuestions = StudentSurveyResponse::where('user_id', $user->id)
            ->distinct('question_id')
            ->count('question_id');

        if ($results->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'has_results' => false,
                'message' => 'لم تقم بإجراء الاستبيان بعد للحصول على التوصيات.',
                'recommendations' => [],
                'summary' => [
                    'answered_questions' => 0,
                    'completed_at' => null,
                    'duration_minutes' => null,
                ],
            ]);
        }

        $formatted = $results->map(function ($res) {
            $major = $res->major;
            $deanshipName = $major->deanship ? $major->deanship->name : ($major->faculty ? $major->faculty->name : 'جامعي');

            return [
                'id' => $res->id,
                'major_id' => $major->id,
                'title' => $major->title,
                'match_percentage' => (float) $res->match_percentage,
                'ai_feedback' => $res->ai_feedback,
                'description' => $major->description,
                'cover_image' => $major->cover_image,
                'deanship_name' => $deanshipName,
                'min_high_school_score' => (float) $major->min_high_school_score,
                'total_credit_hours' => $major->total_credit_hours,
                'credit_hour_fee' => (float) $major->credit_hour_fee,
                'career_opportunities' => $major->career_opportunities,
                'profile' => [
                    'analytical' => (int) ($major->trait_analytical ?? 0),
                    'technical' => (int) ($major->trait_technical ?? 0),
                    'creative' => (int) ($major->trait_creative ?? 0),
                    'practical' => (int) ($major->trait_practical ?? 0),
                    'communicative' => (int) ($major->trait_communicative ?? 0),
                    'leadership' => (int) ($major->trait_leadership ?? 0),
                    'humanitarian' => (int) ($major->trait_humanitarian ?? 0),
                    'precision' => (int) ($major->trait_precision ?? 0),
                    'family_group' => $major->family_group,
                ],
            ];
        });

        return response()->json([
            'status' => 'success',
            'has_results' => true,
            'top_match' => $formatted->first(),
            'recommendations' => $formatted,
            'summary' => [
                'answered_questions' => $answeredQuestions,
                'completed_at' => $latestResponse?->created_at?->toISOString(),
                'duration_minutes' => null,
            ],
        ]);
    }
}
