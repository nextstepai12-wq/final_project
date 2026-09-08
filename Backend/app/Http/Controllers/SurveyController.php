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

        // جلب جميع المجالات النشطة
        $allInterests = \App\Models\AcademicInterest::where('is_active', true)->get();

        // فلترة المجالات الأكاديمية المؤهلة لمعدل وفرع الطالب عبر استعلام مجمع فائق السرعة
        $eligibleFamilyCodes = [];
        if ($highSchoolScore !== null && $highSchoolScore > 0) {
            $eligibleFamilyCodes = \App\Models\Major::query()
                ->where('min_high_school_score', '<=', $highSchoolScore)
                ->when($branchId, function ($bq) use ($branchId) {
                    $bq->where(function ($sq) use ($branchId) {
                        $sq->whereHas('highSchoolBranches', function ($hsb) use ($branchId) {
                            $hsb->where('high_school_branches.id', $branchId);
                        })->orWhereDoesntHave('highSchoolBranches');
                    });
                })
                ->pluck('family_code')
                ->filter()
                ->unique()
                ->toArray();
        }

        $eligibleInterests = $allInterests->filter(function ($interest) use ($highSchoolScore, $branchId, $eligibleFamilyCodes) {
            return $this->isInterestEligible($interest, $highSchoolScore, $branchId, $eligibleFamilyCodes);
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

        $totalActive = SurveyQuestion::where('interest_id', $interestId)
            ->where('is_active', true)
            ->count();

        if ($totalActive === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'لا توجد أسئلة متوفرة لهذا المسار حالياً.'
            ], 404);
        }

        // نستخدم ceil حتى تمثل المحاولة نصف الأسئلة المتاحة (15 سؤالاً من أصل 30)
        $questionsLimit = (int) ceil($totalActive * 0.5);

        $questions = SurveyQuestion::where('interest_id', $interestId)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($questionsLimit)
            ->with(['options' => function ($query) {
                $query->select('id', 'question_id', 'option_text');
            }])
            ->get(['id', 'question_text', 'type', 'order_index'])
            ->sortBy([['order_index', 'asc'], ['id', 'asc']])
            ->values();

        // صياغة الاستجابة وتصفية الحقول الحساسة وتنظيف نصوص الأسئلة من أي بادئات
        $formattedQuestions = $questions->map(function ($q) {
            $cleanText = trim(preg_replace('/^.*?Q\d+\s*[-—–:]\s*/u', '', $q->question_text));
            return [
                'id' => $q->id,
                'text' => $cleanText ?: $q->question_text,
                'type' => $q->type,
                'options' => $q->options->map(function ($opt) {
                    return [
                        'id' => $opt->id,
                        'text' => $opt->option_text,
                    ];
                })->values()->toArray(),
            ];
        });

        $attemptToken = Crypt::encryptString(json_encode([
            'user_id' => $user->id,
            'interest_id' => $interestId,
            'question_ids' => $questions->pluck('id')->values()->all(),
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
     * التحقق من أهلية المجال الأكاديمي لمعدل وفرع الطالب
     */
    private function isInterestEligible($interest, ?float $highSchoolScore, ?int $branchId, array $eligibleFamilyCodes = []): bool
    {
        $familyCode = $interest->family_code;

        // 1. فلتر الفرع الدراسي (أدبي = 2، تجاري = 3، صناعي = 4)
        if ($branchId === 2) { // أدبي
            if (in_array($familyCode, ['F7', 'F8', 'F9'])) { // استبعاد الهندسة، العلوم البحتة، الطب والصحة
                return false;
            }
        } elseif ($branchId === 3) { // تجاري
            if (in_array($familyCode, ['F7', 'F8', 'F9'])) { // استبعاد الهندسة، العلوم، الطب
                return false;
            }
        } elseif ($branchId === 4) { // صناعي
            if (in_array($familyCode, ['F9', 'F11', 'F12'])) { // استبعاد الطب، الشريعة، واللغات الأدبية
                return false;
            }
        }

        // 2. فلتر المعدل: التحقق من وجود كود العائلة ضمن العائلات المؤهلة
        if ($highSchoolScore !== null && $highSchoolScore > 0 && !empty($eligibleFamilyCodes)) {
            return in_array($familyCode, $eligibleFamilyCodes);
        }

        return true;
    }

    /**
     * حفظ إجابات الطالب في قاعدة البيانات (تدعم اختيار إجابة واحدة أو إجابتين كحد أقصى لكل سؤال)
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
            'answers.*.selected_option_ids' => 'required|array|min:1|max:2',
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
            ->where('is_active', true)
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

        DB::transaction(function () use ($userId, $attemptQuestionIds, $insertRows) {
            // حذف أي إجابات سابقة لنفس الأسئلة لمنع التراكم عند إعادة الاستبيان
            StudentSurveyResponse::where('user_id', $userId)
                ->whereIn('question_id', $attemptQuestionIds)
                ->delete();

            if (!empty($insertRows)) {
                StudentSurveyResponse::insert($insertRows);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ إجاباتك بنجاح 🎉',
        ]);
    }
}
