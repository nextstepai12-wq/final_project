<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use App\Models\Major;
use App\Models\RecommendationResult;

class RecommendationController extends Controller
{
    /**
     * خريطة الأبعاد السيكومترية الثمانية
     */
    private const DIMENSION_MAP = [
        'A'   => 'analytical',
        'T'   => 'technical',
        'C'   => 'creative',
        'P'   => 'practical',
        'Com' => 'communicative',
        'L'   => 'leadership',
        'H'   => 'humanitarian',
        'Pr'  => 'precision',
    ];

    /**
     * احتساب نتائج التوصيات بناءً على إجابات الاستبيان وفلاتر المعدل والفرع
     */
    public function generate(Request $request)
    {
        @set_time_limit(120);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $userId = $user->id;
        $profile = $user->profile;
        $highSchoolScore = $profile?->high_school_score !== null ? (float) $profile->high_school_score : null;
        $branchId = $profile?->high_school_branch_id ? (int) $profile->high_school_branch_id : null;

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

        // 1) احتساب نسب الطالب في الأبعاد السيكومترية الثمانية
        $calcData = $this->calculateStudentDimensionPercentages($userId);
        $studentPercentages = $calcData['percentages'];
        $surveyFamilyCodes = $calcData['family_codes'];

        // 2) استعلام التخصصات المؤهلة مع فلاتر المعدل والفرع
        $majorsQuery = Major::query()
            ->select([
                'id', 'title', 'family_code', 'family_group', 'description',
                'min_high_school_score', 'total_credit_hours', 'credit_hour_fee',
                'cover_image', 'deanship_id', 'faculty_id', 'career_opportunities',
                'trait_analytical', 'trait_technical', 'trait_creative',
                'trait_practical', 'trait_communicative', 'trait_leadership',
                'trait_humanitarian', 'trait_precision',
                'target_analytical', 'target_technical', 'target_creative',
                'target_practical', 'target_communicative', 'target_leadership',
                'target_humanitarian', 'target_precision',
            ]);

        // =========================================================================
        // فلتر معدل الثانوية العامة (حماية صارمة: لا يظهر أي تخصص بمعدل قبول أعلى من معدل الطالب)
        // =========================================================================
        if ($highSchoolScore !== null && $highSchoolScore > 0) {
            $majorsQuery->where('min_high_school_score', '<=', $highSchoolScore);
        }

        // =========================================================================
        // فلتر الفرع بالثانوية العامة (علمي، أدبي، تجاري، صناعي)
        // =========================================================================
        if ($branchId) {
            $majorsQuery->where(function ($q) use ($branchId) {
                $q->whereHas('highSchoolBranches', function ($bq) use ($branchId) {
                    $bq->where('high_school_branches.id', $branchId);
                })->orWhereDoesntHave('highSchoolBranches');
            });

            // استثناءات مباشرة للفروع الأدبية والتجارية لمنع التخصصات الطبية والهندسية
            if ($branchId === 2) { // أدبي
                $majorsQuery->whereNotIn('family_code', ['F7', 'F8', 'F9'])
                    ->where('title', 'not like', '%هندسة%')
                    ->where('title', 'not like', '%طب %')
                    ->where('title', 'not like', '%تمريض%')
                    ->where('title', 'not like', '%صيدل%');
            } elseif ($branchId === 3) { // تجاري
                $majorsQuery->whereNotIn('family_code', ['F7', 'F8', 'F9'])
                    ->where('title', 'not like', '%هندسة%')
                    ->where('title', 'not like', '%طب %')
                    ->where('title', 'not like', '%تمريض%');
            } elseif ($branchId === 4) { // صناعي
                $majorsQuery->whereNotIn('family_code', ['F9', 'F11', 'F12'])
                    ->where('title', 'not like', '%طب %')
                    ->where('title', 'not like', '%شريعة%');
            }
        }

        $allEligibleMajors = $majorsQuery->get();

        if ($allEligibleMajors->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على تخصصات مطابقة لمعدلك وفرعك الدراسي الحالي.'
            ], 422);
        }

        // 3) خوارزمية التطابق السيكومتري (Weighted Multi-Dimensional Match)
        $dimensions = ['analytical', 'technical', 'creative', 'practical', 'communicative', 'leadership', 'humanitarian', 'precision'];

        $scoredMajors = $allEligibleMajors->map(function ($major) use ($studentPercentages, $surveyFamilyCodes, $dimensions) {
            $weightedDiffSum = 0;
            $totalWeight = 0;

            foreach ($dimensions as $dim) {
                $studentVal = $studentPercentages[$dim] ?? 70;
                $targetVal = (float) ($major->{'target_' . $dim} ?? 70);
                $importance = (int) ($major->{'trait_' . $dim} ?? 1); // 0 to 3

                $diff = abs($studentVal - $targetVal);
                $similarity = max(0, 100 - $diff);

                $weight = $importance + 1; // 1 to 4
                $weightedDiffSum += ($similarity * $weight);
                $totalWeight += $weight;
            }

            $rawMatch = $totalWeight > 0 ? ($weightedDiffSum / $totalWeight) : 75;

            // أولوية للتخصصات التابعة لنفس العائلة التي أجاب عنها الطالب
            if (!empty($surveyFamilyCodes) && in_array($major->family_code, $surveyFamilyCodes)) {
                $rawMatch += 6.0;
            }

            $finalMatch = round(min(98.0, max(60.0, $rawMatch)), 1);
            $major->match_pct = $finalMatch;

            return $major;
        })->sortByDesc('match_pct')->values();

        $top3Majors = $scoredMajors->take(3);

        DB::transaction(function () use ($userId, $top3Majors, $highSchoolScore) {
            RecommendationResult::where('user_id', $userId)->delete();

            foreach ($top3Majors as $major) {
                $scoreText = $highSchoolScore ? " ومعدلك ({$highSchoolScore}%)" : "";
                RecommendationResult::create([
                    'user_id' => $userId,
                    'major_id' => $major->id,
                    'match_percentage' => $major->match_pct,
                    'ai_feedback' => "بناءً على تحليلك السيكومتري{$scoreText}، أظهرت توافقاً بنسبة {$major->match_pct}% مع تخصص {$major->title} لامتلاكك المهارات والمتطلبات الأكاديمية اللازمة.",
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
        @set_time_limit(120);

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

        // احتساب بروفايل مهارات الطالب الفعلية من إجاباته
        $calcData = $this->calculateStudentDimensionPercentages($user->id);
        $studentPercentages = $calcData['percentages'];

        $formatted = $results->map(function ($res) use ($studentPercentages) {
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
                // يتم تحويل النسبة المئوية بحيث تعطي النتيجة الصحيحة في الفرونت إند (score = profile[trait] * 33.33)
                'profile' => [
                    'analytical'    => round(($studentPercentages['analytical'] ?? 75) / 33.33, 2),
                    'leadership'    => round(($studentPercentages['leadership'] ?? 70) / 33.33, 2),
                    'technical'     => round(($studentPercentages['technical'] ?? 80) / 33.33, 2),
                    'communicative' => round(($studentPercentages['communicative'] ?? 70) / 33.33, 2),
                    'creative'      => round(($studentPercentages['creative'] ?? 65) / 33.33, 2),
                    'precision'     => round(($studentPercentages['precision'] ?? 85) / 33.33, 2),
                    'practical'     => round(($studentPercentages['practical'] ?? 75) / 33.33, 2),
                    'humanitarian'  => round(($studentPercentages['humanitarian'] ?? 60) / 33.33, 2),
                    'family_group'  => $major->family_group,
                ],
            ];
        });

        // جلب تخصصات أخرى مقترحة تناسب معدل وفرع الطالب
        $recommendedMajorIds = $results->pluck('major_id')->toArray();
        $profile = $user->profile;
        $otherMajors = Major::whereNotIn('id', $recommendedMajorIds)
            ->when($profile?->high_school_score, function ($q, $score) {
                $q->where('min_high_school_score', '<=', $score);
            })
            ->when($profile?->high_school_branch_id === 2, function ($q) {
                $q->whereNotIn('family_code', ['F7', 'F8', 'F9'])->where('title', 'not like', '%هندسة%');
            })
            ->limit(5)
            ->pluck('title')
            ->toArray();

        // إضافة التخصصات الأخرى إلى القائمة لتعرضها الواجهة
        $otherRecommendations = collect($otherMajors)->map(function ($title) {
            return ['title' => $title];
        });

        $fullRecommendations = $formatted->concat($otherRecommendations)->values();

        return response()->json([
            'status' => 'success',
            'has_results' => true,
            'top_match' => $formatted->first(),
            'recommendations' => $fullRecommendations,
            'summary' => [
                'answered_questions' => $answeredQuestions,
                'completed_at' => $latestResponse?->created_at?->toISOString(),
                'duration_minutes' => 5,
            ],
        ]);
    }

    /**
     * احتساب نسب الطالب في الأبعاد السيكومترية الثمانية من إجاباته الفعلية
     */
    private function calculateStudentDimensionPercentages(int $userId): array
    {
        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        $studentPoints = [];
        $questionIds = $responses->pluck('question_id')->unique()->values()->all();

        foreach ($responses as $resp) {
            if (!$resp->selectedOption || empty($resp->selectedOption->option_value)) {
                continue;
            }

            $weights = json_decode($resp->selectedOption->option_value, true);
            if (!is_array($weights)) {
                continue;
            }

            foreach ($weights as $dimCode => $score) {
                $dimName = self::DIMENSION_MAP[$dimCode] ?? strtolower($dimCode);
                $studentPoints[$dimName] = ($studentPoints[$dimName] ?? 0) + (float) $score;
            }
        }

        // احتساب الحد الأقصى للنقاط لكل بعد في الأسئلة التي أجاب عليها الطالب
        $maxPoints = [];
        if (!empty($questionIds)) {
            $options = SurveyQuestionOption::whereIn('question_id', $questionIds)
                ->select('question_id', 'option_value')
                ->get()
                ->groupBy('question_id');

            foreach ($options as $qId => $qOptions) {
                $qMax = [];
                foreach ($qOptions as $opt) {
                    $w = json_decode($opt->option_value, true);
                    if (is_array($w)) {
                        foreach ($w as $dimCode => $val) {
                            $dimName = self::DIMENSION_MAP[$dimCode] ?? strtolower($dimCode);
                            $qMax[$dimName] = max($qMax[$dimName] ?? 0, (float) $val);
                        }
                    }
                }
                foreach ($qMax as $dimName => $val) {
                    $maxPoints[$dimName] = ($maxPoints[$dimName] ?? 0) + $val;
                }
            }
        }

        $percentages = [];
        foreach (self::DIMENSION_MAP as $dimCode => $dimName) {
            $earned = $studentPoints[$dimName] ?? 0;
            $max = $maxPoints[$dimName] ?? 0;
            $pct = $max > 0 ? ($earned / $max) * 100 : 70;
            $percentages[$dimName] = round(min(100.0, max(30.0, $pct)), 1);
        }

        // جلب رموز العائلات التي شملتها أسئلة الاستبيان
        $familyCodes = SurveyQuestion::whereIn('survey_questions.id', $questionIds)
            ->join('academic_interests', 'survey_questions.interest_id', '=', 'academic_interests.id')
            ->pluck('academic_interests.family_code')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return [
            'percentages'  => $percentages,
            'family_codes' => $familyCodes,
        ];
    }
}
