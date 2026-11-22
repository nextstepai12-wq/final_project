<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RecommendationResult;
use App\Models\CareerJob;
use App\Models\Scholarship;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestionOption;
use Illuminate\Support\Facades\DB;
use App\Services\WorkshopPhase;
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
                'description'      => $major->description ,
                'match_percentage' => (float) $res->match_percentage,
                'min_score'        => (float) $major->min_high_school_score,
                'credit_hour_fee'  => (float) $major->credit_hour_fee,
                'detail_url'       => route('majors.show', $major->id),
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
    'analytical'    => ['name' => 'التحليلي', 'percentage' => null],
    'technical'     => ['name' => 'التقني', 'percentage' => null],
    'creative'      => ['name' => 'الإبداعي', 'percentage' => null],
    'practical'     => ['name' => 'العملي', 'percentage' => null],
    'communicative' => ['name' => 'التواصلي', 'percentage' => null],
    'leadership'    => ['name' => 'القيادي', 'percentage' => null],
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
        @set_time_limit(120);
        $userId = auth()->id();
        // 1) الكورسات والورشات من محرك التوصية الذكي (AI)
        $oppItems = collect();
        try {
            $oppRec = app(\App\Services\OpportunityRecommenderClient::class)->forStudent($userId);
            // تصحيح: المفتاح في استجابة بايثون هو recommendations وليس items
            $oppItems = collect($oppRec['recommendations'] ?? $oppRec['items'] ?? []);
        } catch (\Throwable $e) {
            \Log::warning('OpportunityRecommender failed: ' . $e->getMessage());
        }
        // المفتاح داخل عنصر التوصية هو item.key (مثل course:5 أو opportunity:2)
        $metaByOpp = $oppItems->keyBy(function ($rec) {
            return $rec['item']['key'] ?? $rec['item_key'] ?? ('course:' . ($rec['item']['source_id'] ?? ''));
        });


                // جلب كورسات المراكز المنشورة
             // جلب أسماء المراكز
           // جلب أسماء المراكز
        $centers = \App\Models\Center::pluck('name', 'id');

        // جلب كورسات المراكز
             // جلب كورسات المراكز
        $trainingCourses = \App\Models\CenterCourse::query()
            ->whereIn('status', ['published', 'active'])
            ->get()
            ->map(function ($c) use ($metaByOpp, $centers) {
                $key = 'course:' . $c->id;
                $meta = $metaByOpp->get($key);

                // إذا الدورة رشحها الـ AI نأخذ نسبتها، وإذا لم يرشحها نضع 0
                $match = $meta ? (int) round($meta['score'] ?? 0) : 0;

                $price = (float) ($c->price ?? 0);
                $priceLabel = $price <= 0 ? 'مجانية' : $price . ' ' . ($c->currency ?: 'شيكل');

                // 1) استخراج أبرز المحاور التدريبية من بيانات الدورة (Syllabus)
                $syllabusList = [];
                if (!empty($c->syllabus)) {
                    $rawS = is_array($c->syllabus) ? $c->syllabus : json_decode($c->syllabus, true);
                    if (is_array($rawS)) {
                        foreach ($rawS as $sItem) {
                            if (is_string($sItem) && trim($sItem) !== '') {
                                $syllabusList[] = trim($sItem);
                            } elseif (is_array($sItem) && !empty($sItem['title'])) {
                                $syllabusList[] = trim($sItem['title']);
                            }
                        }
                    }
                }
                if (empty($syllabusList)) {
                    $syllabusList = [
                        'مقدمة شاملة والأساسيات المعتمدة في ' . ($c->title ?: 'المساق'),
                        'التطبيق العملي على المشاريع الواقعية واستخدام الأدوات',
                        'أفضل الممارسات وسير العمل المتقدم في المجال',
                        'مشروع التخرج والتقييم النهائي للمخرجات'
                    ];
                }

                // 2) استخراج المهارات المكتسبة (Learning Outcomes / Skills)
                $skillsList = [];
                if (!empty($c->learning_outcomes)) {
                    $rawO = is_array($c->learning_outcomes) ? $c->learning_outcomes : json_decode($c->learning_outcomes, true);
                    if (is_array($rawO)) {
                        foreach ($rawO as $oItem) {
                            if (is_string($oItem) && trim($oItem) !== '') {
                                $skillsList[] = trim($oItem);
                            } elseif (is_array($oItem) && !empty($oItem['title'])) {
                                $skillsList[] = trim($oItem['title']);
                            }
                        }
                    }
                }
                if (empty($skillsList)) {
                    $skillsList = array_values(array_filter([
                        $c->category ?: 'مهارات متخصصة',
                        'التطبيق العملي المباشر',
                        'حل المشكلات وتطوير الحلول',
                        'إدارة وتنفيذ المشاريع باحترافية',
                        'الجاهزية لسوق العمل'
                    ]));
                }

                return [
                    'id'             => (string) $c->id,
                    'title'          => $c->title,
                    'provider'       => $centers[$c->center_id] ?? 'مركز تدريبي معتمد',
                    'type'           => 'course',
                    'type_label'     => 'دورة تدريبية',
                    'field'          => $c->category ?: 'تطوير مهني وتقني',
                    'mode'           => $c->delivery_mode ?: 'onsite',
                    'mode_label'     => match ($c->delivery_mode) {
                        'online' => 'عن بُعد (أونلاين)',
                        'hybrid' => 'هجين',
                        default  => 'حضوري / مقر المركز',
                    },
                    'price_label'    => $priceLabel,
                    'price_type'     => $price <= 0 ? 'free' : 'paid',
                    'match'          => $match,
                    'is_recommended' => (bool) $meta,
                    'desc'           => $c->description ?: 'دورة تدريبية متخصصة ومميزة.',
                    'why'            => !empty($meta['reasons']) ? collect($meta['reasons'])->pluck('text')->implode('، ') : 'تتوافق مع تخصصك البرمجي والمسار المهني',
                    'duration'       => $c->duration ? ($c->duration . ' ' . ($c->duration_unit ?: 'ساعة')) : 'مرنة',
                    'level'          => $c->level ?: 'مبتدئ',
                    'syllabus'       => $syllabusList,
                    'skills'         => $skillsList,
                    // الرابط المباشر لصفحة الدورة في المركز العام
                    'link'           => url('/general-centers/' . ($c->center_id ?: '1') . '/courses/' . $c->id),
                ];
            });
           // حصر العرض فقط على الكورسات ذات التوافق مع التخصص والمرشحة من الـ AI مرتبة بالأولوية
        if ($metaByOpp->isNotEmpty()) {
            $trainingCourses = $trainingCourses
                ->filter(fn ($c) => $c['is_recommended'] && $c['match'] >= 37)
                ->sortByDesc('match')
                ->values();
        }




        // 2) المنح الدراسية النشطة
        $studentGpa = auth()->user()?->profile?->gpa;

        $scholarships = Scholarship::with(['university', 'major', 'faculty', 'deanship'])
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map(function ($item) use ($studentGpa) {
                $coverage = (float) $item->discount_percentage >= 100
                    ? 'تمويل كامل'
                    : ((float) $item->discount_percentage > 0
                        ? 'إعفاء ' . (int) $item->discount_percentage . '%'
                        : 'تمويل جزئي');

                $match = 94;
                if ($studentGpa !== null && $item->min_score !== null) {
                    if ($studentGpa >= $item->min_score) {
                        $match = min(98, round(88 + (($studentGpa - $item->min_score) / max(1, 100 - $item->min_score)) * 10));
                    } else {
                        $match = max(70, round(85 - (($item->min_score - $studentGpa) * 1.5)));
                    }
                } elseif ((float) $item->discount_percentage >= 100) {
                    $match = 96;
                } elseif ((float) $item->discount_percentage >= 75) {
                    $match = 94;
                } else {
                    $match = 89;
                }

                return [
                    'id' => (string) $item->id,
                    'title' => $item->title,
                    'provider' => $item->provider ?: ($item->university?->name ?? 'جهة مانحة'),
                    'country' => $item->country ?: ($item->is_external ? 'دولي' : 'فلسطين'),
                    'location' => $item->location ?: ($item->is_external ? 'جامعات معتمدة' : 'فلسطين'),
                    'degree' => $item->type ?: 'بكالوريوس',
                    'field' => $item->major?->title ?: 'جميع التخصصات',
                    'deadline' => $item->deadline ?: 'مفتوحة الآن',
                    'coverage' => $coverage,
                    'discount_percentage' => (float) $item->discount_percentage,
                    'match' => $match,
                    'description' => $item->description ?: 'فرصة أكاديمية للطلبة المؤهلين.',
                    'benefits' => $item->benefits ?: [],
                    'eligibility' => $item->eligibility ?: [],
                    'documents' => $item->documents ?: [],
                    'link' => $item->apply_url ?: route('login'),
                    'applyUrl' => $item->apply_url ?: route('login'),
                    'type_label' => 'منحة دراسية',
                ];




            });

            // 3) الوظائف من محرك التوصية (مع جلب الـ 20 وظيفة المخزنة إذا كان السيرفر الخارجي مغلقاً)
        $jobItems = collect();
        try {
            $jobRec   = app(\App\Services\JobRecommenderClient::class)->forStudent($userId);
            $jobItems = collect($jobRec['recommendations'] ?? []);
        } catch (\Throwable $e) {
            \Log::warning('JobRecommender failed: ' . $e->getMessage());
        }

        // إذا لم يكن سيرفر 9000 مشغلاً، نسترجع الـ 20 وظيفة الموصى بها والمحفوظة في قاعدة البيانات للطالب
        if ($jobItems->isEmpty()) {
            $savedMatches = \App\Models\StudentJobMatch::where('user_id', $userId)
                ->orderByDesc('match_score')
                ->limit(20)
                ->get();

            if ($savedMatches->isNotEmpty()) {
                $jobItems = $savedMatches->map(function ($m) {
                    return [
                        'job_id' => $m->job_id,
                        'match_score' => $m->match_score,
                        'matched_skills' => $m->matched_skills ?? [],
                    ];
                });
            }
        }

        $metaByJob = $jobItems->keyBy('job_id');

        $query = CareerJob::visible()->with('skills:id,name,name_ar,name_en');

        // إذا وُجدت وظائف موصى بها للطالب (سواء من السيرفر أو من قاعدة البيانات)، نعرضها هي فقط مرتبة حسب التوافق
        if ($metaByJob->isNotEmpty()) {
            $jobs = $query->whereIn('id', $metaByJob->keys())->get()
                ->sortByDesc(fn ($j) => $metaByJob->get($j->id)['match_score'] ?? 0)
                ->values();
        } else {
            // في حال عدم وجود أي توصيات للطالب، نعرض أحدث 20 وظيفة
            $jobs = $query->orderByDesc('source_posted_at')->orderByDesc('id')->limit(20)->get();
        }
        $jobRecommendations = $jobs->map(function ($job) use ($metaByJob) {
            $meta  = $metaByJob->get($job->id, []);
            $match = (int) round(((float) ($meta['match_score'] ?? 0)) * 100);

            $workplace = $job->workplace_type;
            $modeLabel = match ($workplace) {
                'remote' => 'عن بُعد',
                'hybrid' => 'هجين',
                'onsite' => 'من مقر الشركة',
                default => 'غير محدد',
            };



            $employmentType = (string) ($job->employment_type ?? '');
            $isInternship = str_contains(strtolower($employmentType), 'intern')
                || str_contains(strtolower($employmentType), 'training')
                || str_contains($employmentType, 'تدريب');

            return [
                'id' => (string) $job->id,
                'title' => $job->title,
                'provider' => $job->company_name ?: 'جهة التوظيف',
                'company' => $job->company_name,
                'description' => $job->description ?? '',
                'country' => $job->country ?? '',
                'location' => $job->location ?? $job->country ?? 'غير محدد',
                'mode' => $workplace ?: 'remote',
                'mode_label' => $modeLabel,
                'job_type' => $employmentType ?: ($isInternship ? 'تدريب' : 'وظيفة'),
                'field' => $job->experience_level ?? '',
                'level' => $job->experience_level ?? 'غير محدد',
                'salary' => $job->salary ?? $job->salary_range ?? 'غير محدد',
                'skills' => $job->skills->map(fn ($skill) =>
                    $skill->name_ar ?: ($skill->name ?: $skill->name_en)
                )->filter()->values()->all(),
                'link' => $job->application_url ?? $job->apply_url ?? $job->url ?? '#',
                'match' => $match,
                'why' => !empty($meta['matched_skills'])
                    ? 'تطابق مهاراتك: ' . implode('، ', $meta['matched_skills'])
                    : '',
                'type_label' => $isInternship ? 'فرصة تدريبية' : 'فرصة وظيفية',
            ];

        });

               // 4) ورشات العمل النشطة (Workshops)
        // 4) ورشات العمل النشطة (Workshops) الموصى بها حسب التخصص والمهارات
        // الكلمات الدالة على تخصص الطالب (هندسة البرمجيات وتكنولوجيا المعلومات)
               // 4) ورشات العمل النشطة (Workshops) الموصى بها حسب التخصص والمهارات
   $registeredWorkshopIds = DB::table('workshop_registrations')
    ->where('user_id', $userId)->where('status', 'registered')
    ->pluck('workshop_id')->toArray();

$studentStems = $this->studentStems($userId);

$workshops = DB::table('workshops as w')
    ->join('centers as c', 'c.id', '=', 'w.center_id')
    ->where('c.status', 'active')
    ->where(function ($q) use ($registeredWorkshopIds) {
        $q->where('w.status', 'published')
          ->orWhere(fn ($x) => $x->whereIn('w.status', ['cancelled', 'pending_review'])
                                  ->whereIn('w.id', $registeredWorkshopIds));
    })
    ->select([
        'w.id', 'w.title', 'w.description', 'w.category', 'w.instructor_name',
        'w.delivery_mode', 'w.location', 'w.starts_at', 'w.ends_at', 'w.capacity',
        'w.price', 'w.currency', 'w.status', 'w.cancellation_reason', 'w.cancelled_by_type',
        'c.name as center_name',
        DB::raw("(select count(*) from workshop_registrations r
                  where r.workshop_id = w.id and r.status = 'registered') as registered_count"),
    ])
    ->orderBy('w.starts_at', 'asc')
    ->get()
    ->map(function ($w) use ($metaByOpp, $studentStems, $registeredWorkshopIds) {
        $meta = $metaByOpp->get('workshop:' . $w->id)
            ?? $metaByOpp->get('opportunity:' . $w->id)
            ?? $metaByOpp->get((string) $w->id);

        $match = 0;
        $why = '';

        if ($meta && !empty($meta['score'])) {
            $match = (int) round($meta['score']);
            $why = !empty($meta['reasons'])
                ? collect($meta['reasons'])->pluck('text')->implode('، ')
                : 'مرشحة من محرك التوصيات الذكي';
        } elseif ($studentStems) {
            $text = mb_strtolower(($w->title ?? '') . ' ' . ($w->category ?? '') . ' ' . ($w->description ?? ''));
            $hits = collect($studentStems)->filter(fn ($s) => mb_strpos($text, $s) !== false)->count();

            if ($hits >= 2) {
                $match = min(95, 70 + $hits * 5);
                $why = 'تتوافق مع تخصصك ومهاراتك';
            } elseif ($hits === 1) {
                $match = 58;
                $why = 'لها علاقة بمجال تخصصك';
            }
        }

        $price       = (float) $w->price;
        $isCancelled = $w->status === 'cancelled';
        $phase       = WorkshopPhase::of($w);
        $isFull      = $w->capacity !== null && $w->registered_count >= $w->capacity;
        $isReg       = in_array($w->id, $registeredWorkshopIds);

        return [
            'id'            => (string) $w->id,
            'title'         => $w->title,
            'provider'      => $w->center_name ?: ($w->instructor_name ?: 'منصة NextStep'),
            'type'          => 'workshop',
            'type_label'    => 'ورشة عمل',
            'field'         => $w->category ?: 'تطوير مهني وتقني',
            'mode'          => $w->delivery_mode,
            'mode_label'    => match ($w->delivery_mode) {
                'online' => 'عن بُعد (أونلاين)',
                'hybrid' => 'هجين',
                default  => 'من مقر المركز / حضوري',
            },
            'price_label'   => $price <= 0 ? 'مجانية' : $price . ' ' . ($w->currency ?: 'شيكل'),
            'price_type'    => $price <= 0 ? 'free' : 'paid',
            'match'         => $match,
            'why'           => $why,
            'desc'          => $w->description ?: 'ورشة تدريبية وتطبيقية مميزة.',
            'duration'      => $w->starts_at ? \Carbon\Carbon::parse($w->starts_at)->format('Y-m-d h:i A') : 'قريباً',
            'link'          => url('/workshops'),
            'status'        => $w->status,
            'phase'         => $phase,
            'phase_label'   => WorkshopPhase::label($phase),
            'is_ended'      => $phase === 'ended',
            'is_full'       => $isFull,
            'seats_left'    => $w->capacity !== null ? max(0, $w->capacity - $w->registered_count) : null,
            'is_registered' => $isReg,
            'is_cancelled'  => $isCancelled,
            'cancel_reason' => $isCancelled ? $w->cancellation_reason : null,
            'can_register'  => $w->status === 'published' && $phase === 'upcoming' && ! $isFull && ! $isReg,
            'register_url'  => $isCancelled ? null : route('workshops.register', $w->id),
        ];
    })
    ->filter(fn ($w) => $w['is_registered'] || (! $w['is_ended'] && $w['match'] >= 50))
    ->sortBy([['is_ended', 'asc'], ['match', 'desc']])
    ->values();

    // ↓↓↓ أضيفي هذين السطرين هنا ↓↓↓
    $studentProfile = auth()->user()->profile;
    $overallMatch = (int) round($trainingCourses->avg('match') ?? 0);

    return view('student.recommendations', compact(
        'trainingCourses',
        'scholarships',
        'jobRecommendations',
        'workshops',
        'studentProfile',
        'overallMatch'
    ));
}
public function studyPlan()
{
    $user = Auth::user()->load('profile.currentMajor', 'profile.currentUniversity');
    $major = $user->profile?->currentMajor;
    $university = $user->profile?->currentUniversity;

    $studyPlan = null;
    if ($major) {
        $query = \App\Models\StudyPlan::with('studyPlanCourses.course')
            ->where('major_id', $major->id)
            ->where('status', 'confirmed')
            ->where('is_current', true);
        if ($university) {
            $query->where('university_id', $university->id);
        }
        $studyPlan = $query->first();
    }

    $studentCourses = \App\Models\StudentCourse::where('user_id', $user->id)
        ->with('studyPlanCourse.course')
        ->get();

    // أكواد المساقات المسجلة والمنجزة
    $enrolledCourseCodes = $studentCourses->where('status', 'enrolled')
        ->pluck('studyPlanCourse.course.code')->filter()->values()->toArray();

    $completedCourseCodes = $studentCourses->where('status', 'completed')
        ->pluck('studyPlanCourse.course.code')->filter()->values()->toArray();

    $planCourses = $studyPlan?->studyPlanCourses ?? collect();
    $hoursOfPc   = fn($pc) => (float) ($pc->effective_credit_hours ?? 0);

    // الساعات
    $completedIds   = $studentCourses->where('status', 'completed')
        ->pluck('study_plan_course_id')->all();

    $totalHours     = $planCourses->sum($hoursOfPc);
    $completedHours = $planCourses->whereIn('id', $completedIds)->sum($hoursOfPc);
    $remainingHours = max(0, $totalHours - $completedHours);

    // السنة والفصل الحاليين (من الساعات المنجزة)
    $curYear = null;
    $curSem  = null;
    $acc     = 0;

    foreach ($planCourses->groupBy('year_number')->sortKeys() as $y => $yearCourses) {
        foreach ($yearCourses->groupBy('semester_number')->sortKeys() as $s => $semCourses) {
            $acc += $semCourses->sum($hoursOfPc);
            if ($completedHours < $acc) {
                $curYear = (int) $y;
                $curSem  = (int) $s;
                break 2;
            }
        }
    }

    // عبء الفصل الحالي (المساقات المسجلة حالياً)
    $currentCourses   = $studentCourses->where('status', 'enrolled')
        ->filter(fn ($sc) => $sc->studyPlanCourse);
    $currentLoadHours = $currentCourses->sum(fn ($sc) => $hoursOfPc($sc->studyPlanCourse));
    $currentLoadCount = $currentCourses->count();
    $maxLoadHours     = 19;

    // المعدل والمرتبة
    $currentGpa = $user->profile?->gpa;
    $gradeLabel = null;
    if ($currentGpa !== null) {
        $g = (float) $currentGpa;
        $gradeLabel = $g <= 4.0
            ? match (true) { $g >= 3.65 => 'امتياز', $g >= 3.0 => 'جيد جداً', $g >= 2.5 => 'جيد', $g >= 2.0 => 'مقبول', default => 'ضعيف' }
            : match (true) { $g >= 90 => 'امتياز', $g >= 80 => 'جيد جداً', $g >= 70 => 'جيد', $g >= 60 => 'مقبول', default => 'ضعيف' };
    }

    // الفصول المتبقية (تقدير: 18 ساعة بالفصل)
    $remainingSemesters = $remainingHours > 0 ? (int) ceil($remainingHours / 18) : 0;
    $gradSeason = $totalHours == 0
        ? '—'
        : ($remainingSemesters ? 'بعد ' . $remainingSemesters . ' فصول تقريباً' : 'مكتمل');

    return view('student.study-plan', compact(
        'user', 'major', 'studyPlan', 'enrolledCourseCodes', 'completedCourseCodes',
        'totalHours', 'completedHours', 'remainingHours',
        'currentLoadHours', 'currentLoadCount', 'maxLoadHours',
        'currentGpa', 'gradeLabel', 'remainingSemesters', 'gradSeason',
        'curYear', 'curSem'
    ));



}



/** كلمات مأخوذة من بيانات الطالب نفسه (جذور 4 أحرف لتغطية التصريفات: برمجة/برمجيات) */
private function studentStems(int $userId): array
{
    $texts = [auth()->user()->profile?->currentMajor?->title];

    $texts = array_merge($texts,
        RecommendationResult::where('user_id', $userId)
            ->with('major:id,title')
            ->orderByDesc('match_percentage')
            ->take(3)->get()
            ->pluck('major.title')->all()
    );

    \App\Models\StudentJobMatch::where('user_id', $userId)
        ->orderByDesc('match_score')->limit(20)->get()
        ->each(function ($m) use (&$texts) {
            foreach ((array) ($m->matched_skills ?? []) as $s) {
                $texts[] = is_string($s) ? $s : '';
            }
        });

 $tokens = preg_split('/[\s,،\-\/()]+/u', mb_strtolower(implode(' ', array_filter($texts))));

return collect($tokens)
    ->filter(fn ($t) => $t !== '' && mb_strlen($t) >= 3)
    ->map(function ($t) {
        $t = preg_replace('/^ال/u', '', $t);
        return mb_substr($t, 0, 4);
    })
    ->filter(fn ($s) => mb_strlen($s) >= 3)
    ->unique()->values()->all();
}


}
