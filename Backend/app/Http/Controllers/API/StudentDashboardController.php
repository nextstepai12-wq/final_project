<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RecommendationResult;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestionOption;

class StudentDashboardController extends Controller
{
    /**
     * خريطة الأبعاد السيكومترية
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
     * جلب بيانات لوحة تحكم الطالب الكاملة
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'غير مصرح لك بالوصول، يرجى تسجيل الدخول.'
            ], 401);
        }

        // تحميل علاقات البروفايل بالكامل
        $user->load([
            'profile.highSchoolBranch',
            'profile.currentUniversity',
            'profile.currentMajor',
        ]);

        $profile = $user->profile;

        // 1. بيانات الطالب الأساسية
        $avatarUrl = ($profile && $profile->avatar_path)
            ? asset('storage/' . $profile->avatar_path)
            : 'https://i.pravatar.cc/150?img=13';

        $studentData = [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'phone'      => $profile?->phone,
            'city'       => $profile?->city ?? 'غير محدد',
            'avatar_url' => $avatarUrl,
        ];

        // 2. بيانات البروفايل الأكاديمي
        $branchName = $profile?->highSchoolBranch?->name 
            ?? $profile?->highSchoolBranch?->title 
            ?? 'علمي';

        $displayScore = null;
        if ($profile?->gpa !== null) {
            $displayScore = $profile->gpa . '%';
        } elseif ($profile?->high_school_score !== null) {
            $displayScore = $profile->high_school_score . '%';
        }

        $academicProfile = [
            'student_type'            => $profile?->student_type === 'university_student' ? 'طالب جامعي' : 'طالب توجيهي',
            'student_type_raw'        => $profile?->student_type ?? 'new_student',
            'high_school_branch_name' => $branchName,
            'high_school_score'       => $profile?->high_school_score !== null ? (float) $profile->high_school_score : null,
            'gpa'                     => $profile?->gpa !== null ? (float) $profile->gpa : null,
            'score_display'           => $displayScore ?? 'غير محدد',
            'graduation_year'         => $profile?->graduation_year ?? 2026,
            'academic_level'          => $profile?->academic_level,
            'current_university'      => $profile?->currentUniversity?->name,
            'current_major'           => $profile?->currentMajor?->title,
        ];

        // 3. حالة الاستبيان والتوصيات
        $recommendationResults = RecommendationResult::where('user_id', $user->id)
            ->with(['major.deanship', 'major.faculty'])
            ->orderByDesc('match_percentage')
            ->take(3)
            ->get();

        $hasCompletedQuiz = $recommendationResults->isNotEmpty() 
            || StudentSurveyResponse::where('user_id', $user->id)->exists();

        // 4. التخصصات المقترحة الحقيقية
        $rankLabels = ['الأول', 'الثاني', 'الثالث'];
        $bgClasses  = ['bg-cs', 'bg-se', 'bg-cyber'];

        $suggestedSpecializations = [];
        foreach ($recommendationResults as $index => $res) {
            $major = $res->major;
            if (!$major) continue;

            $suggestedSpecializations[] = [
                'id'               => $res->id,
                'major_id'         => $major->id,
                'rank'             => $rankLabels[$index] ?? ('رقم ' . ($index + 1)),
                'bg_class'         => $bgClasses[$index % 3],
                'title'            => $major->title,
                'description'      => $major->description ?: 'تخصص أكاديمي متميز وفرص مهنية واعدة في سوق العمل الحديث.',
                'match_percentage' => (float) $res->match_percentage,
                'min_score'        => (float) $major->min_high_school_score,
                'credit_hour_fee'  => (float) $major->credit_hour_fee,
                'detail_url'       => '../specialization-detail.html?id=' . $major->id,
            ];
        }

        // 5. احتساب أبعاد التقييم السيكومترية الستة
        $evaluationDimensions = $this->calculateSixDimensions($user->id, $hasCompletedQuiz);

        return response()->json([
            'status' => 'success',
            'data' => [
                'student'                   => $studentData,
                'academic_profile'          => $academicProfile,
                'has_completed_quiz'        => $hasCompletedQuiz,
                'suggested_specializations' => $suggestedSpecializations,
                'evaluation_dimensions'     => $evaluationDimensions,
            ]
        ]);
    }

    /**
     * احتساب النسب المئوية للأبعاد الستة المطلوبة في لوحة الطالب
     */
    private function calculateSixDimensions(int $userId, bool $hasCompletedQuiz): array
    {
        // القيم الافتراضية في حال لم يجرِ الطالب الاختبار بعد
        $defaults = [
            'analytical'    => ['name' => 'التحليلي', 'percentage' => 90],
            'technical'     => ['name' => 'التقني',   'percentage' => 85],
            'creative'      => ['name' => 'الإبداعي', 'percentage' => 78],
            'practical'     => ['name' => 'العملي',   'percentage' => 70],
            'communicative' => ['name' => 'التواصلي', 'percentage' => 60],
            'leadership'    => ['name' => 'القيادي',  'percentage' => 55],
        ];

        if (!$hasCompletedQuiz) {
            return $defaults;
        }

        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        if ($responses->isEmpty()) {
            return $defaults;
        }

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

        // احتساب النقاط القصوى للأسئلة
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

        $dimensions = [
            'analytical'    => ['name' => 'التحليلي', 'percentage' => 90],
            'technical'     => ['name' => 'التقني',   'percentage' => 85],
            'creative'      => ['name' => 'الإبداعي', 'percentage' => 78],
            'practical'     => ['name' => 'العملي',   'percentage' => 70],
            'communicative' => ['name' => 'التواصلي', 'percentage' => 60],
            'leadership'    => ['name' => 'القيادي',  'percentage' => 55],
        ];

        foreach ($dimensions as $key => &$dim) {
            $earned = $studentPoints[$key] ?? 0;
            $max    = $maxPoints[$key] ?? 0;
            if ($max > 0) {
                $pct = round(($earned / $max) * 100);
                $dim['percentage'] = (int) min(100, max(25, $pct));
            }
        }

        return $dimensions;
    }
}
