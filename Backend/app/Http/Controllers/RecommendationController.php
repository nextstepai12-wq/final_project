<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Services\QuizAttemptPolicy;
use App\Models\QuizAttempt;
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
         // فحص حالة إعادة الاختبار باستخدام QuizAttemptPolicy
        $status = app(QuizAttemptPolicy::class)->status($user);

if (!$status['allowed']) {
    return response()->json([
        'status'       => 'error',
        'message'      => 'لا يمكنك إعادة الاختبار الآن. سيكون متاحاً بعد ' . $status['available_at']->locale('ar')->diffForHumans(null, true) . '.',
        'available_at' => $status['available_at']->toIso8601String(),
    ], 429);
}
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
            ->with('psychometricProfile')
            ->select([
                'id', 'title', 'degree_type', 'description',
                'min_high_school_score', 'total_credit_hours', 'credit_hour_fee',
                'cover_image', 'deanship_id', 'faculty_id', 'career_opportunities'
            ]);

        // فلتر معدل الثانوية العامة
        if ($highSchoolScore !== null && $highSchoolScore > 0) {
            $majorsQuery->where('min_high_school_score', '<=', $highSchoolScore);
        }

        // فلتر نوع الدرجة العلمية المفضلة (not_sure يتجاوز الفلتر)
        $preferredDegree = $profile?->preferred_degree_type;
        if ($preferredDegree && $preferredDegree !== 'not_sure') {
            $mappedDegree = $preferredDegree;
            if ($preferredDegree === 'bachelor') $mappedDegree = 'بكالوريوس';
            if ($preferredDegree === 'diploma') $mappedDegree = 'دبلوم';

            $majorsQuery->where('degree_type', $mappedDegree);
        }

        // فلتر الفرع بالثانوية العامة
        if ($branchId) {
            $majorsQuery->where(function ($q) use ($branchId) {
                $q->whereHas('highSchoolBranches', function ($bq) use ($branchId) {
                    $bq->where('high_school_branches.id', $branchId);
                })->orWhereDoesntHave('highSchoolBranches');
            });
        }

        $allEligibleMajors = $majorsQuery->get();

        if ($allEligibleMajors->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على تخصصات مطابقة لمعدلك وفرعك الدراسي ضمن هذا الميل الأكاديمي.'
            ], 422);
        }

        // 3) خوارزمية التطابق السيكومتري
        $dimensions = ['analytical', 'technical', 'creative', 'practical', 'communicative', 'leadership', 'humanitarian', 'precision'];

        $scoredMajors = $allEligibleMajors->map(function ($major) use ($studentPercentages, $surveyFamilyCodes, $dimensions) {
            $weightedDiffSum = 0;
            $totalWeight = 0;

            foreach ($dimensions as $dim) {
                $studentVal = $studentPercentages[$dim] ?? 70;
                $targetVal = (float) ($major->psychometricProfile->{'target_' . $dim} ?? 70);
                $importance = (int) ($major->psychometricProfile->{'trait_' . $dim} ?? 1); // 0 to 3

                $diff = abs($studentVal - $targetVal);
                $similarity = max(0, 100 - $diff);

                $weight = $importance + 1; // 1 to 4
                $weightedDiffSum += ($similarity * $weight);
                $totalWeight += $weight;
            }

            $rawMatch = $totalWeight > 0 ? ($weightedDiffSum / $totalWeight) : 75;

            // خصم للتخصصات من عائلات غير مشمولة بأسئلة الاستبيان
            $familyCode = $major->psychometricProfile?->family_code;
            if (!empty($surveyFamilyCodes) && !in_array($familyCode, $surveyFamilyCodes, true)) {
                $rawMatch -= 25;
            }

            // النسبة بين 30 و98
            $finalMatch = round(min(98.0, max(30.0, $rawMatch)), 1);
            $major->match_pct = $finalMatch;

            return $major;
        })->sortByDesc('match_pct')->unique('title')->values();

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

$n = QuizAttempt::where('user_id', $userId)->max('attempt_number') ?? 0;
    QuizAttempt::create([
        'user_id'        => $userId,
        'attempt_number' => $n + 1,
        'completed_at'   => now(),
    ]);
});

        return response()->json([
            'status' => 'success',
            'message' => 'تم احتساب التوصيات بنجاح 🚀',
            'total_recommendations' => $top3Majors->count(),
        ]);
    }

    /**
     * إرجاع أفضل التوصيات الحالية للطالب لعرضها في صفحة النتائج
     */
    public function show(Request $request)
    {
        @set_time_limit(120);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $results = RecommendationResult::where('user_id', $user->id)
            ->with(['major.deanship', 'major.faculty', 'major.psychometricProfile'])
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
            $universityId = $major->faculty?->university_id ?? $major->deanship?->university_id;

            return [
                'id' => $res->id,
                'major_id' => $major->id,
                'university_id' => $universityId,
                'title' => $major->title,
                'degree_type' => $major->degree_type,
                'match_percentage' => (float) $res->match_percentage,
                'ai_feedback' => $res->ai_feedback,
                'description' => $major->description,
                'cover_image' => $major->cover_image,
                'deanship_name' => $deanshipName,
                'min_high_school_score' => (float) $major->min_high_school_score,
                'total_credit_hours' => $major->total_credit_hours,
                'credit_hour_fee' => (float) $major->credit_hour_fee,
                'career_opportunities' => $major->career_opportunities,
                // للتوافق مع النسخ القديمة من الواجهة (score = profile[trait] * 33.33)
                'profile' => [
                    'analytical'    => round(($studentPercentages['analytical'] ?? 75) / 33.33, 2),
                    'leadership'    => round(($studentPercentages['leadership'] ?? 70) / 33.33, 2),
                    'technical'     => round(($studentPercentages['technical'] ?? 80) / 33.33, 2),
                    'communicative' => round(($studentPercentages['communicative'] ?? 70) / 33.33, 2),
                    'creative'      => round(($studentPercentages['creative'] ?? 65) / 33.33, 2),
                    'precision'     => round(($studentPercentages['precision'] ?? 85) / 33.33, 2),
                    'practical'     => round(($studentPercentages['practical'] ?? 75) / 33.33, 2),
                    'humanitarian'  => round(($studentPercentages['humanitarian'] ?? 60) / 33.33, 2),
                    'family_group'  => $major->psychometricProfile->family_group ?? 'عام',
                ],
            ];
        });

        // تخصصات أخرى تناسب معدل وفرع الطالب (مع major_id والجامعة)
        $recommendedMajorIds = $results->pluck('major_id')->toArray();
        $profile = $user->profile;

        $otherRecommendations = Major::with(['deanship:id,university_id', 'faculty:id,university_id'])
            ->whereNotIn('id', $recommendedMajorIds)
            ->when($profile?->high_school_score, fn ($q, $score) => $q->where('min_high_school_score', '<=', $score))
            ->when((int) $profile?->high_school_branch_id === 2, function ($q) {
                $q->whereNotIn('family_code', ['F7', 'F8', 'F9'])->where('title', 'not like', '%هندسة%');
            })
            ->get(['id', 'title', 'deanship_id', 'faculty_id'])
            ->unique('title')
            ->take(5)
            ->map(fn ($m) => [
                'major_id'      => $m->id,
                'title'         => $m->title,
                'university_id' => $m->faculty?->university_id ?? $m->deanship?->university_id,
            ])
            ->values();

        // مهارات الطالب (0-100) + المتوسط العام (null إذا أقل من 5 طلاب)
        $dims = ['analytical', 'technical', 'practical', 'creative', 'communicative', 'leadership'];
        $skills = [
            'student' => collect($dims)->mapWithKeys(fn ($d) => [$d => $studentPercentages[$d] ?? 0])->all(),
            'average' => $this->averageDimensionPercentages($dims),
        ];

        return response()->json([
            'status' => 'success',
            'has_results' => true,
            'top_match' => $formatted->first(),
            'recommendations' => $formatted->values(),
            'other_majors' => $otherRecommendations,
            'skills' => $skills,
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

        // الحد الأقصى للنقاط لكل بعد في الأسئلة التي أجاب عليها الطالب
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

        // رموز العائلات التي شملتها أسئلة الاستبيان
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

    /**
     * متوسط نسب الأبعاد لدى الطلاب (مخزّن ساعة). يرجع null إذا أقل من 5 طلاب.
     */
    private function averageDimensionPercentages(array $keys): ?array
    {
        return Cache::remember('survey.avg_dimensions', 3600, function () use ($keys) {
            $userIds = StudentSurveyResponse::select('user_id')->distinct()->limit(200)->pluck('user_id');

            if ($userIds->count() < 5) {
                return null;
            }

            $sums = array_fill_keys($keys, 0);
            foreach ($userIds as $uid) {
                $p = $this->calculateStudentDimensionPercentages((int) $uid)['percentages'];
                foreach ($keys as $k) {
                    $sums[$k] += $p[$k] ?? 0;
                }
            }

            return array_map(fn ($s) => round($s / $userIds->count(), 1), $sums);
        });
    }
}
