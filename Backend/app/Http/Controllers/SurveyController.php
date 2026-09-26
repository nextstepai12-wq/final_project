<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;
use App\Models\StudentSurveyResponse;

class SurveyController extends Controller
{
    /**
     * جلب أسئلة الاستبيان الخاصة بميل الطالب الأكاديمي مع فلترة الفرع والمعدل
     */
    public function getQuestions(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $profile = $user->profile;
        $highSchoolScore = $profile?->high_school_score !== null ? (float) $profile->high_school_score : null;
        $branchId = $profile?->high_school_branch_id ? (int) $profile->high_school_branch_id : null;
        $preferredDegree = $profile?->preferred_degree_type;

        // جلب جميع المجالات النشطة
        $allInterests = \App\Models\AcademicInterest::where('is_active', \Illuminate\Support\Facades\DB::raw('true'))->get();

        // فلترة المجالات الأكاديمية المؤهلة لمعدل وفرع ونوع درجة الطالب عبر استعلام مجمع فائق السرعة
        $eligibleFamilyCodes = [];
        if ($highSchoolScore !== null && $highSchoolScore > 0) {
            $query = \App\Models\Major::query()
                ->where('min_high_school_score', '<=', $highSchoolScore)
                ->when($branchId, function ($bq) use ($branchId) {
                    $bq->where(function ($sq) use ($branchId) {
                        $sq->whereHas('highSchoolBranches', function ($hsb) use ($branchId) {
                            $hsb->where('high_school_branches.id', $branchId);
                        })->orWhereDoesntHave('highSchoolBranches');
                    });
                })
                ->when($preferredDegree && $preferredDegree !== 'not_sure', function ($dq) use ($preferredDegree) {
                    $mappedDegree = $preferredDegree;
                    if ($preferredDegree === 'bachelor') $mappedDegree = 'بكالوريوس';
                    if ($preferredDegree === 'diploma') $mappedDegree = 'دبلوم';

                    $dq->where(function ($subQ) use ($mappedDegree) {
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
                        $dq->where('title', 'not like', '%دبلوم%');
                    } elseif ($mappedDegree === 'دبلوم') {
                        $dq->where('title', 'not like', '%بكالوريوس%');
                    }
                });

            $eligibleFamilyCodes = $query
                ->pluck('family_code')
                ->filter()
                ->unique()
                ->toArray();
        }

        $eligibleInterests = $allInterests->filter(function ($interest) use ($highSchoolScore, $eligibleFamilyCodes) {
            if ($highSchoolScore !== null && $highSchoolScore > 0 && !empty($eligibleFamilyCodes)) {
                return in_array($interest->family_code, $eligibleFamilyCodes);
            }
            return true;
        });

        if ($eligibleInterests->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا توجد تخصصات متاحة تطابق معدلك وفرعك الدراسي الحالي.'
            ], 422);
        }

        // جلب ميول الطالب الموثّق
        $userInterests = $user->academicInterests;

        // في حال كان الطالب جديداً ولم يسجل ميولاً بعد، نسند له أول مجال مؤهل لمعدله وفرعه
        if ($userInterests->isEmpty()) {
            $defaultInterest = $eligibleInterests->first();
            $user->academicInterests()->syncWithoutDetaching([$defaultInterest->id]);
            $userInterests = collect([$defaultInterest]);
        }

        $interestId = $request->query('interest_id');

        if ($interestId) {
            $interestId = (int) $interestId;
            $isEligible = $eligibleInterests->contains('id', $interestId);

            if (!$isEligible) {
                // إذا طلب الطالب مجالاً يتطلب معدلاً أعلى أو فرعاً مختلفاً، نرجعه لأول مجال مؤهل له
                $fallbackInterest = $eligibleInterests->firstWhere('id', $userInterests->first()?->id) ?? $eligibleInterests->first();
                $interestId = $fallbackInterest->id;
            }
        } else {
            // اختيار أول ميل مؤهل للطالب
            $eligibleUserInterest = $userInterests->first(function ($item) use ($eligibleInterests) {
                return $eligibleInterests->contains('id', $item->id);
            });

            $interestId = $eligibleUserInterest ? $eligibleUserInterest->id : $eligibleInterests->first()->id;
        }

        $query = SurveyQuestion::where('interest_id', $interestId)
            ->where('is_active', \Illuminate\Support\Facades\DB::raw('true'))
            ->has('options'); // استبعاد الأسئلة التي ليس لها خيارات

        $totalActive = (clone $query)->count();

        if ($totalActive === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا توجد أسئلة مكتملة متوفرة لهذا المسار حالياً.'
            ], 404);
        }

        // تقييد عدد الأسئلة إلى 20 سؤال كحد أقصى
        $questionsLimit = min(20, $totalActive);

        $questions = $query->inRandomOrder()
            ->limit($questionsLimit)
            ->with(['options' => function ($query) {
                $query->select('id', 'question_id', 'option_text');
            }])
            ->get(['id', 'question_text', 'type', 'order_index'])
            ->sortBy([['order_index', 'asc'], ['id', 'asc']])
            ->values();

        // صياغة الاستجابة وتصفية الحقول الحساسة وتنظيف نصوص الأسئلة والخيارات من أي بادئات أو شَرطات
        $formattedQuestions = $questions->map(function ($q) {
            $cleanText = trim(preg_replace('/^.*?Q\d+\s*[-—–:]\s*/u', '', $q->question_text));
            $cleanText = preg_replace('/^[\s\-—–•]+/u', '', $cleanText);

            return [
                'id' => $q->id,
                'text' => $cleanText ?: $q->question_text,
                'type' => $q->type,
                'options' => $q->options->map(function ($opt) {
                    $cleanOpt = preg_replace('/^[\s\-—–•]+/u', '', trim($opt->option_text));
                    return [
                        'id' => $opt->id,
                        'text' => $cleanOpt ?: $opt->option_text,
                    ];
                })->values()->toArray(),
            ];
        });

        $attemptToken = Crypt::encryptString(json_encode([
            'user_id' => $user->id,
            'interest_id' => $interestId,
            'question_ids' => $questions->pluck('id')->values()->all(),
            'start_time' => now()->timestamp,
        ], JSON_THROW_ON_ERROR));

        $activeInterest = $allInterests->firstWhere('id', $interestId);

        return response()->json([
            'status' => 'success',
            'interest_id' => $interestId,
            'interest_name' => $activeInterest ? $activeInterest->name : 'المسار المختار',
            'total' => $questionsLimit,
            'attempt_token' => $attemptToken,
            'questions' => $formattedQuestions,
        ]);
    }


    /**
     * حفظ إجابات الطالب في قاعدة البيانات (تدعم اختيار إجابة واحدة لكل سؤال)
     */
    public function submitResponses(Request $request)
    {
        @set_time_limit(120);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'غير مصرح'], 401);
        }

        $validator = Validator::make($request->all(), [
            'interest_id' => 'required|integer',
            'attempt_token' => 'required|string',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|integer',
            'answers.*.selected_option_ids' => 'required|array|size:1',
            'answers.*.selected_option_ids.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'بيانات الإدخال غير صالحة.',
                'errors' => $validator->errors()
            ], 422);
        }

        $interestId = (int) $request->interest_id;

        try {
            $attempt = json_decode(Crypt::decryptString($request->attempt_token), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'محاولة الاستبيان غير صالحة أو منتهية.',
            ], 422);
        }

        $attemptQuestionIds = array_values(array_unique(array_map('intval', $attempt['question_ids'] ?? [])));
        if ((int) ($attempt['user_id'] ?? 0) !== (int) $user->id
            || (int) ($attempt['interest_id'] ?? 0) !== $interestId
            || empty($attemptQuestionIds)) {
            return response()->json([
                'status' => 'error',
                'message' => 'محاولة الاستبيان غير صالحة.',
            ], 422);
        }

        // التحقق من أن المجال المطلوب يخص هذا الطالب
        $userInterestIds = $user->academicInterests()->pluck('academic_interests.id')->toArray();
        if (!in_array($interestId, $userInterestIds)) {
            return response()->json([
                'status' => 'error',
                'message' => 'الميل الأكاديمي المحدد غير مصرح به لهذا الطالب.'
            ], 403);
        }

        // لا نقبل إلا الأسئلة التي كانت ضمن المجموعة الموقعة لهذه المحاولة.
        $validQuestionIds = SurveyQuestion::whereIn('id', $attemptQuestionIds)
            ->where('interest_id', $interestId)
            ->where('is_active', \Illuminate\Support\Facades\DB::raw('true'))
            ->pluck('id')
            ->toArray();

        $submittedQuestionIds = array_column($request->answers, 'question_id');

        if (count($submittedQuestionIds) !== count(array_unique($submittedQuestionIds))
            || count($submittedQuestionIds) !== count($attemptQuestionIds)
            || count($validQuestionIds) !== count($attemptQuestionIds)
            || !empty(array_diff($attemptQuestionIds, $submittedQuestionIds))
            || !empty(array_diff($submittedQuestionIds, $attemptQuestionIds))) {
            return response()->json([
                'status' => 'error',
                'message' => 'يرجى الإجابة على جميع أسئلة هذه المحاولة قبل الإنهاء.',
            ], 422);
        }

        // التحقق من أن كل الأسئلة تنتمي لنفس المجال
        foreach ($submittedQuestionIds as $qId) {
            if (!in_array($qId, $validQuestionIds)) {
                return response()->json([
                    'status' => 'error',
                    'message' => "السؤال رقم {$qId} لا ينتمي إلى هذا المجال الأكاديمي."
                ], 422);
            }
        }

        $optionQuestionIds = SurveyQuestionOption::whereIn(
            'id',
            collect($request->answers)->pluck('selected_option_ids')->flatten()->unique()->values()
        )->pluck('question_id', 'id');

        foreach ($request->answers as $answer) {
            foreach (array_unique($answer['selected_option_ids']) as $optionId) {
                if ((int) $optionQuestionIds->get($optionId, 0) !== (int) $answer['question_id']) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'أحد الخيارات لا ينتمي إلى السؤال المحدد.',
                    ], 422);
                }
            }
        }

        // تخزين الإجابات بقاعدة البيانات دفعة واحدة فائقة السرعة (Bulk Insert)
        $userId = $user->id;
        $now = now();
        $insertRows = [];

        foreach ($request->answers as $ans) {
            foreach ($ans['selected_option_ids'] as $optionId) {
                $insertRows[] = [
                    'user_id' => $userId,
                    'question_id' => (int) $ans['question_id'],
                    'selected_option_id' => (int) $optionId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::transaction(function () use ($userId, $insertRows) {
            // حذف أي إجابات سابقة للطالب بالكامل (تصفير الاستبيان) لمنع تراكم الأسئلة القديمة مع الجديدة
            StudentSurveyResponse::where('user_id', $userId)->delete();

            if (!empty($insertRows)) {
                StudentSurveyResponse::insert($insertRows);
            }
        });

        // حساب وقت الاختبار
        $durationMinutes = 5;
        if (isset($attempt['start_time'])) {
            $durationMinutes = max(1, (int) round((now()->timestamp - $attempt['start_time']) / 60));
        }
        \Illuminate\Support\Facades\Cache::put('survey_duration_' . $userId, $durationMinutes, now()->addDays(30));

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ إجاباتك بنجاح 🎉',
        ]);
    }
}
