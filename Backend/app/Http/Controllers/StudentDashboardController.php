<?php

namespace App\Http\Controllers;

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
     * عرض لوحة تحكم الطالب وتوفير البيانات الكاملة
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'غير مصرح، يرجى تسجيل الدخول'
                ], 401);
            }
            return redirect()->route('login');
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
            'phone'      => $profile?->phone ?? 'غير مضاف',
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
            'score_display'           => $displayScore ?? 'غير مضاف',
            'graduation_year'         => $profile?->graduation_year ?? 2026,
            'academic_level'          => $profile?->academic_level ?? 'غير محدد',
            'current_university'      => $profile?->currentUniversity?->name ?? 'غير محدد',
            'current_major'           => $profile?->currentMajor?->title ?? 'غير محدد',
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
                'description'      => $major->description ?: 'البرمجة، الذكاء الاصطناعي، تحليل البيانات، وتطوير الأنظمة الذكية.',
                'match_percentage' => (float) $res->match_percentage,
                'min_score'        => (float) $major->min_high_school_score,
                'credit_hour_fee'  => (float) $major->credit_hour_fee,
                'detail_url'       => route('majors.show', $major->id),
            ];
        }

        // إذا لم تكن هناك توصيات مسجلة بعد، نضع التخصصات الافتراضية
        if (empty($suggestedSpecializations)) {
            $suggestedSpecializations = [
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الأول',
                    'bg_class'         => 'bg-cs',
                    'title'            => 'علوم الحاسوب',
                    'description'      => 'البرمجة، الذكاء الاصطناعي، تحليل البيانات، وتطوير الأنظمة الذكية.',
                    'match_percentage' => 95,
                    'detail_url'       => url('/universities'),
                ],
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الثاني',
                    'bg_class'         => 'bg-se',
                    'title'            => 'هندسة البرمجيات',
                    'description'      => 'تصميم وتطوير البرمجيات، إدارة المشاريع التقنية، وهندسة النظم.',
                    'match_percentage' => 90,
                    'detail_url'       => url('/universities'),
                ],
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الثالث',
                    'bg_class'         => 'bg-cyber',
                    'title'            => 'الأمن السيبراني',
                    'description'      => 'حماية الأنظمة والشبكات، تحليل المخاطر، والتحقيق الرقمي.',
                    'match_percentage' => 88,
                    'detail_url'       => url('/universities'),
                ],
            ];
        }

        // 5. احتساب أبعاد التقييم السيكومترية الستة
        $evaluationDimensions = $this->calculateSixDimensions($user->id, $hasCompletedQuiz);

        // إذا كان الطلب AJAX أو يريد JSON
        if ($request->wantsJson() || $request->ajax()) {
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

        // 6. بيانات إضافية للشاشة
        $lastAssessment = RecommendationResult::where('user_id', $user->id)->latest()->first();
        $lastAssessmentDate = $lastAssessment ? $lastAssessment->created_at->format('Y-m-d') : '—';
        $registrationDate = $user->created_at ? $user->created_at->format('Y-m-d') : '—';
        $submissionDate = $profile && $profile->updated_at ? $profile->updated_at->format('Y-m-d') : '—';
        $progressLevel = $hasCompletedQuiz ? 'مكتمل' : 'قيد الانتظار';

        // عرض صفحة Blade
        return view('student.dashboard', compact(
            'user',
            'profile',
            'studentData',
            'academicProfile',
            'hasCompletedQuiz',
            'suggestedSpecializations',
            'evaluationDimensions',
            'lastAssessmentDate',
            'registrationDate',
            'submissionDate',
            'progressLevel'
        ));
    }

    /**
     * احتساب النسب المئوية للأبعاد الستة المطلوبة في لوحة الطالب
     */
    private function calculateSixDimensions(int $userId, bool $hasCompletedQuiz): array
    {
        $dimensions = [
            'analytical'    => ['name' => 'التحليلي', 'percentage' => 90],
            'technical'     => ['name' => 'التقني',   'percentage' => 85],
            'creative'      => ['name' => 'الإبداعي', 'percentage' => 78],
            'practical'     => ['name' => 'العملي',   'percentage' => 70],
            'communicative' => ['name' => 'التواصلي', 'percentage' => 60],
            'leadership'    => ['name' => 'القيادي',  'percentage' => 55],
        ];

        if (!$hasCompletedQuiz) {
            return $dimensions;
        }

        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        if ($responses->isEmpty()) {
            return $dimensions;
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

    public function recommendations()
    {
        $trainingCourses = \App\Models\TrainingCourse::all();
        return view('student.recommendations', compact('trainingCourses'));
    }

    public function studyPlan()
    {
        $user = Auth::user()->load('profile.currentMajor', 'profile.currentUniversity');
        $major = $user->profile?->currentMajor;
        $university = $user->profile?->currentUniversity;

        $studyPlan = null;
        if ($major) {
            $query = \App\Models\StudyPlan::with('studyPlanCourses.course')
                            ->where('major_id', $major->id);
            if ($university) {
                $query->where('university_id', $university->id);
            }
            $studyPlan = $query->first();
        }

        $enrolledCourseCodes = [];
        if ($user) {
            $enrolledCourseCodes = \App\Models\StudentCourse::where('user_id', $user->id)
                ->where('status', 'enrolled')
                ->with('studyPlanCourse.course')
                ->get()
                ->pluck('studyPlanCourse.course.code')
                ->toArray();
        }

        return view('student.study-plan', compact('user', 'major', 'studyPlan', 'enrolledCourseCodes'));
    }

    public function enrolledCourses()
    {
        $user = Auth::user()->load('profile.currentMajor', 'profile.currentUniversity');
        $major = $user->profile?->currentMajor;
        $university = $user->profile?->currentUniversity;

        $studyPlan = null;
        if ($major) {
            $query = \App\Models\StudyPlan::with('studyPlanCourses.course')
                            ->where('major_id', $major->id);
            if ($university) {
                $query->where('university_id', $university->id);
            }
            $studyPlan = $query->first();
        }

        $enrolledCourses = [];
        if ($user) {
            $enrolledCourses = $user->studentCourses()
                ->with('studyPlanCourse.course')
                ->where('status', 'enrolled')
                ->get()
                ->groupBy(function ($studentCourse) {
                    $yearNames = [1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة', 4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة'];
                    $semNames = [1 => 'الفصل الأول', 2 => 'الفصل الثاني', 3 => 'الفصل الصيفي'];
                    
                    $yearNum = $studentCourse->studyPlanCourse->year_number;
                    $semNum = $studentCourse->studyPlanCourse->semester_number;
                    
                    $yearName = $yearNames[$yearNum] ?? "السنة {$yearNum}";
                    $semName = $semNames[$semNum] ?? "الفصل {$semNum}";
                    
                    return $yearName . ' - ' . $semName;
                });
        }
                            
        return view('student.enrolled-courses', compact('user', 'major', 'studyPlan', 'enrolledCourses'));
    }

    /**
     * تحميل ملف PDF الخطة الدراسية من التخزين المحلي
     */
    public function downloadPdf(\App\Models\StudyPlan $studyPlan)
    {
        if (!$studyPlan->source_pdf_path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($studyPlan->source_pdf_path)) {
            abort(404, 'ملف الـ PDF غير متوفر.');
        }

        $fileName = $studyPlan->source_pdf_original_name ?: 'study-plan.pdf';

        return \Illuminate\Support\Facades\Storage::disk('local')->download(
            $studyPlan->source_pdf_path,
            $fileName,
            ['Content-Type' => 'application/pdf']
        );
    }
}
