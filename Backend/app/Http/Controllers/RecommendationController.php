<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use App\Models\Major;
use App\Services\PsychometricScoringService;
use App\Models\RecommendationResult;

class RecommendationController extends Controller
{
    public const DIMENSIONS = [
        'analytical',
        'technical',
        'creative',
        'practical',
        'communicative',
        'leadership',
        'humanitarian',
        'precision',
    ];

    private const TRAIT_NAMES_AR = [
        'analytical'    => 'التحليل',
        'technical'     => 'التقنية',
        'creative'      => 'الإبداع',
        'practical'     => 'الجانب العملي',
        'communicative' => 'التواصل',
        'leadership'    => 'القيادة',
        'humanitarian'  => 'الجانب الإنساني',
        'precision'     => 'الدقة',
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
        $scoringService = app(\App\Services\PsychometricScoringService::class);
        $calcData = $scoringService->calculateStudentPercentages($userId);
        $studentPercentages = $calcData['percentages'];

        $surveyFamilyCodes = $calcData['family_codes'];

        // 2) استعلام التخصصات المؤهلة مع فلاتر المعدل والفرع
        $majorsQuery = Major::query()
            ->with('psychometricProfile')
            ->select([
                'id', 'title', 'degree_type', 'description',
                'min_high_school_score', 'total_credit_hours', 'credit_hour_fee',
                'cover_image', 'deanship_id', 'faculty_id', 'career_opportunities',
                'family_code'
            ]);

        // =========================================================================
        // تطبيق الفلاتر الشاملة (Eligibility Filters)
        // =========================================================================
        $majorsQuery = $this->applyEligibilityFilters($majorsQuery, $profile);

        // حصر التخصصات بعائلة الاستبيان الذي أجراه الطالب
        if (!empty($surveyFamilyCodes)) {
            $majorsQuery->whereIn('family_code', $surveyFamilyCodes);
        }

        $allEligibleMajors = $majorsQuery->get();

        if ($allEligibleMajors->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على تخصصات مطابقة لمعدلك وفرعك الدراسي ضمن هذا الميل الأكاديمي.'
            ], 422);
        }

        // 3) خوارزمية التطابق السيكومتري الحتمية وفق النموذج الرياضي المعتمد (NextStep Recommendation Engine)
        $scoredMajors = $allEligibleMajors->map(function ($major) use ($studentPercentages) {
            $sumWeightedScores = 0.0;
            $sumImportance = 0;
            $topMatchedTraits = [];

            foreach (self::DIMENSIONS as $dim) {
                // 10. استبعاد الأبعاد ذات الأهمية 0 (لا تؤثر على النتيجة ولا تدخل في المقام)
                $importance = (int) ($major->psychometricProfile?->{'trait_' . $dim} ?? 0);
                if ($importance <= 0) {
                    continue;
                }

                // 5. Target Score لكل بُعد من 0-100
                $dbTarget = $major->psychometricProfile?->{'target_' . $dim};
                if ($dbTarget !== null) {
                    $majorTarget = (float) $dbTarget;
                } else {
                    // في حال عدم تعيين قيمة صريحة في قاعدة البيانات، تُشتق من مستوى الأهمية
                    $majorTarget = match($importance) {
                        3 => 90.0,
                        2 => 70.0,
                        1 => 55.0,
                        default => 40.0,
                    };
                }

                $studentScore = (float) ($studentPercentages[$dim] ?? 0.0);

                // 6. حساب Difference
                $difference = abs($studentScore - $majorTarget);
                
                // 7. حساب Closeness
                $closeness = 1.0 - ($difference / 100.0);
                $closeness = max(0.0, min(1.0, $closeness));

                // 8. WeightedScore[d] = Closeness[d] * Importance[d]
                $weightedScore = $closeness * $importance;

                $sumWeightedScores += $weightedScore;
                $sumImportance += $importance;

                if ($importance >= 2 && $closeness >= 0.75) {
                    $topMatchedTraits[] = self::TRAIT_NAMES_AR[$dim] ?? $dim;
                }
            }

            // 9. MatchScore = ( SUM(Closeness[d] * Importance[d]) / SUM(Importance[d]) ) * 100
            $matchScore = $sumImportance > 0 ? ($sumWeightedScores / $sumImportance) * 100.0 : 0.0;

            // 11. تم إزالة خصم العائلة بناءً على طلب العميل في التقرير الرسمي

            // تقريب النسبة لمنزلة عشرية واحدة
            $finalMatch = round($matchScore, 1);
            $major->match_pct = $finalMatch;
            $major->highlighted_traits = !empty($topMatchedTraits)
                ? implode(' و', array_slice($topMatchedTraits, 0, 3))
                : 'المهارات الأساسية';

            return $major;
        })->sortByDesc('match_pct')->values();

        // فلترة التخصصات المتشابهة جداً (مثل الأمن السيبراني وهندسة أمن المعلومات السيبراني)
        $uniqueMajors = collect();
        foreach ($scoredMajors as $major) {
            $cleanCurrent = preg_replace('/[^\p{Arabic}]/u', ' ', $major->title);
            $cleanCurrent = str_replace(['بكالوريوس', 'دبلوم', 'هندسة', 'تكنولوجيا', 'ال'], '', $cleanCurrent);
            
            $isDuplicate = $uniqueMajors->contains(function ($accepted) use ($cleanCurrent) {
                $cleanAccepted = preg_replace('/[^\p{Arabic}]/u', ' ', $accepted->title);
                $cleanAccepted = str_replace(['بكالوريوس', 'دبلوم', 'هندسة', 'تكنولوجيا', 'ال'], '', $cleanAccepted);
                
                $words1 = array_filter(explode(' ', trim($cleanCurrent)));
                $words2 = array_filter(explode(' ', trim($cleanAccepted)));
                $intersect = array_intersect($words1, $words2);
                
                // إذا اشتركا في كلمتين رئيسيتين أو أكثر، يعتبر تخصصاً مكرراً
                return count($intersect) >= min(2, max(count($words1), count($words2)));
            });

            if (!$isDuplicate) {
                $uniqueMajors->push($major);
            }
        }
        $scoredMajors = $uniqueMajors;

        // 12. اختيار أعلى 3 تخصصات مؤهلة (Top 3)
        $top3Majors = $scoredMajors->take(3);

        DB::transaction(function () use ($userId, $top3Majors) {
            RecommendationResult::where('user_id', $userId)->delete();

            foreach ($top3Majors as $major) {
                RecommendationResult::create([
                    'user_id' => $userId,
                    'major_id' => $major->id,
                    'match_percentage' => $major->match_pct,
                    'ai_feedback' => "حصل تخصص {$major->title} على نسبة توافق {$major->match_pct}% لأن ملفك قوي في {$major->highlighted_traits}، وهي أبعاد ذات أهمية مرتفعة في هذا التخصص.",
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
        $scoringService = app(\App\Services\PsychometricScoringService::class);
        $calcData = $scoringService->calculateStudentPercentages($user->id);
        $studentPercentages = $calcData['percentages'];

        $formatted = $results->map(function ($res) use ($studentPercentages) {
            $major = $res->major;
            $deanshipName = $major->deanship ? $major->deanship->name : ($major->faculty ? $major->faculty->name : 'جامعي');

            return [
                'id' => $res->id,
                'major_id' => $major->id,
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
                // تمرير النسب المئوية الحقيقية الصافية للطالب
                'profile' => [
                    'analytical'    => (float) ($studentPercentages['analytical'] ?? 0),
                    'leadership'    => (float) ($studentPercentages['leadership'] ?? 0),
                    'technical'     => (float) ($studentPercentages['technical'] ?? 0),
                    'communicative' => (float) ($studentPercentages['communicative'] ?? 0),
                    'creative'      => (float) ($studentPercentages['creative'] ?? 0),
                    'precision'     => (float) ($studentPercentages['precision'] ?? 0),
                    'practical'     => (float) ($studentPercentages['practical'] ?? 0),
                    'humanitarian'  => (float) ($studentPercentages['humanitarian'] ?? 0),
                    'family_code'   => $major->psychometricProfile->family_code ?? $major->family_code ?? 'عام',
                ],
            ];
        });

        // جلب تخصصات أخرى مقترحة تناسب معدل وفرع الطالب
        $recommendedMajorIds = $results->pluck('major_id')->toArray();
        $profile = $user->profile;
        $otherMajorsQuery = Major::whereNotIn('id', $recommendedMajorIds);
        $otherMajorsQuery = $this->applyEligibilityFilters($otherMajorsQuery, $profile);
        
        $surveyFamilyCodes = $calcData['family_codes'] ?? [];
        if (!empty($surveyFamilyCodes)) {
            $otherMajorsQuery->whereIn('family_code', $surveyFamilyCodes);
        }

        $rawOtherMajors = $otherMajorsQuery->pluck('title')->unique();
        
        $acceptedTitles = $formatted->pluck('title')->toArray();
        $finalOther = [];

        foreach ($rawOtherMajors as $title) {
            $cleanCurrent = preg_replace('/[^\p{Arabic}]/u', ' ', $title);
            $cleanCurrent = str_replace(['بكالوريوس', 'دبلوم', 'هندسة', 'تكنولوجيا', 'ال'], '', $cleanCurrent);
            
            $isDuplicate = false;
            foreach (array_merge($acceptedTitles, $finalOther) as $accTitle) {
                $cleanAccepted = preg_replace('/[^\p{Arabic}]/u', ' ', $accTitle);
                $cleanAccepted = str_replace(['بكالوريوس', 'دبلوم', 'هندسة', 'تكنولوجيا', 'ال'], '', $cleanAccepted);
                
                $words1 = array_filter(explode(' ', trim($cleanCurrent)));
                $words2 = array_filter(explode(' ', trim($cleanAccepted)));
                $intersect = array_intersect($words1, $words2);
                
                if (count($intersect) >= min(2, max(count($words1), count($words2)))) {
                    $isDuplicate = true;
                    break;
                }
            }

            if (!$isDuplicate) {
                $finalOther[] = $title;
                if (count($finalOther) >= 5) break;
            }
        }

        // إضافة التخصصات الأخرى إلى القائمة لتعرضها الواجهة
        $otherRecommendations = collect($finalOther)->map(function ($t) {
            return ['title' => $t];
        });

        return response()->json([
            'status' => 'success',
            'has_results' => true,
            'top_match' => $formatted->first(),
            'recommendations' => $formatted->values(),
            'other_majors' => $otherRecommendations,
            'summary' => [
                'answered_questions' => $answeredQuestions,
                'completed_at' => $latestResponse?->created_at?->toISOString(),
                'duration_minutes' => \Illuminate\Support\Facades\Cache::get('survey_duration_' . $user->id, 5),
            ],
        ]);
    }

    private function applyEligibilityFilters($query, $profile)
    {
        $highSchoolScore = $profile?->high_school_score !== null ? (float) $profile->high_school_score : null;
        $branchId = $profile?->high_school_branch_id ? (int) $profile->high_school_branch_id : null;
        $preferredDegree = $profile?->preferred_degree_type;

        if ($highSchoolScore !== null && $highSchoolScore > 0) {
            $query->where('min_high_school_score', '<=', $highSchoolScore);
        }

        if ($branchId) {
            $query->where(function ($q) use ($branchId) {
                $q->whereHas('highSchoolBranches', function ($bq) use ($branchId) {
                    $bq->where('high_school_branches.id', $branchId);
                })->orWhereDoesntHave('highSchoolBranches');
            });
        }

        if ($preferredDegree && $preferredDegree !== 'not_sure') {
            $mappedDegree = $preferredDegree;
            if ($preferredDegree === 'bachelor') $mappedDegree = 'بكالوريوس';
            if ($preferredDegree === 'diploma') $mappedDegree = 'دبلوم';

            $query->where(function ($subQ) use ($mappedDegree) {
                $subQ->where('degree_type', $mappedDegree);
                if ($mappedDegree === 'بكالوريوس') {
                    $subQ->orWhere(function ($tq) {
                        $tq->whereNull('degree_type')->where('title', 'not like', '%دبلوم%');
                    });
                } elseif ($mappedDegree === 'دبلوم') {
                    $subQ->orWhere(function ($tq) {
                        $tq->whereNull('degree_type')->where('title', 'like', '%دبلوم%');
                    });
                }
            });

            if ($mappedDegree === 'بكالوريوس') {
                $query->where('title', 'not like', '%دبلوم%');
            } elseif ($mappedDegree === 'دبلوم') {
                $query->where('title', 'not like', '%بكالوريوس%');
            }
        }

        return $query;
    }

}
