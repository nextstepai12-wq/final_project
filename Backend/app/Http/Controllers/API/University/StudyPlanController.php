<?php

namespace App\Http\Controllers\API\University;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyPlanRequest;
use App\Models\Major;
use App\Models\StudyPlan;
use App\Services\StudyPlanImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudyPlanController extends Controller
{
    public function __construct(
        private readonly StudyPlanImportService $importService,
    ) {
    }

    /**
     * عرض الخطط الدراسية التابعة لجامعة المستخدم الحالي.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $perPage = $validated['per_page'] ?? 20;

        $plans = StudyPlan::query()
            ->where('university_id', $request->user()->university_id)
            ->with([
                'major:id,title',
                'uploadedBy:id,name',
            ])
            ->latest()
            ->paginate($perPage);

        $data = $plans->getCollection()->map(function (StudyPlan $plan) {
            return [
                'id' => $plan->id,
                'title' => $plan->title,
                'major_id' => $plan->major_id,
                'major' => $plan->major?->title,
                'academic_year' => $plan->academic_year,
                'input_method' => $plan->input_method,
                'status' => $plan->status,
                'total_credit_hours' => $plan->total_credit_hours,
                'processing_error' => $plan->processing_error,
                'source_pdf_original_name' => $plan->source_pdf_original_name,
                'uploaded_by' => $plan->uploadedBy?->name,
                'created_at' => $plan->created_at,
                'confirmed_at' => $plan->confirmed_at,
                'version_label' => $plan->version_label,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ],
        ]);
    }

    /**
     * رفع ملف PDF وإنشاء خطة ومعالجتها باستخدام AI.
     */
    public function store(StoreStudyPlanRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $major = Major::findOrFail($validated['major_id']);

        $this->authorize('view', $major);

        $studyPlan = $this->importService->uploadAndProcess(
            file: $request->file('file'),
            major: $major,
            uploadedBy: $request->user(),
            academicYear: (int) $validated['academic_year'],
            strict: (bool) $request->boolean('strict'),
        );

        $failed = $studyPlan->status === 'failed';

        return response()->json([
            'success' => !$failed,
            'message' => $failed
                ? ($studyPlan->processing_error ?: 'فشل استخراج الخطة من الملف.')
                : 'تم رفع الملف ومعالجة الخطة بنجاح. راجع البيانات قبل التأكيد.',
            'study_plan' => $this->serializePlan($studyPlan),
        ], $failed ? 422 : 201);
    }

    /**
     * إنشاء خطة دراسية يدويًا.
     */
    public function manual(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'major_id' => ['required', 'integer', 'exists:majors,id'],
            'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],

            'years' => ['required', 'array', 'min:1'],
            'years.*.year_number' => ['required', 'integer', 'min:1', 'max:10'],

            'years.*.semesters' => ['required', 'array', 'min:1'],
            'years.*.semesters.*.semester_number' => [
                'required', 'integer', 'min:1', 'max:6',
            ],

            'years.*.semesters.*.courses' => ['required', 'array', 'min:1'],
            'years.*.semesters.*.courses.*.course_code' => [
                'required', 'string', 'max:50',
            ],
            'years.*.semesters.*.courses.*.course_name_ar' => [
                'required', 'string', 'min:2', 'max:255',
            ],
            'years.*.semesters.*.courses.*.credit_hours' => [
                'required', 'integer', 'min:1', 'max:99',
            ],
            'years.*.semesters.*.courses.*.prerequisites' => [
                'nullable', 'array',
            ],
        ], [
            'years.required' => 'أضف سنة واحدة على الأقل إلى الخطة.',
            'years.*.semesters.required' => 'كل سنة يجب أن تحتوي على فصل واحد على الأقل.',
            'years.*.semesters.*.courses.required' => 'لا يمكن حفظ فصل دراسي فارغ.',
            'years.*.semesters.*.courses.*.course_code.required' => 'كود المساق مطلوب.',
            'years.*.semesters.*.courses.*.course_name_ar.required' => 'اسم المساق مطلوب.',
            'years.*.semesters.*.courses.*.credit_hours.min' => 'عدد الساعات يجب أن يكون أكبر من صفر.',
        ]);

        $major = Major::findOrFail($validated['major_id']);

        $this->authorize('update', $major);

        $studyPlan = $this->importService->saveManual(
            major: $major,
            uploadedBy: $request->user(),
            academicYear: (int) $validated['academic_year'],
            years: $validated['years'],
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء وحفظ الخطة الدراسية اليدوية.',
            'study_plan' => $this->serializePlan($studyPlan),
        ], 201);
    }

    /**
     * عرض تفاصيل خطة محددة والتحقق من بياناتها.
     */
    public function show(StudyPlan $studyPlan): JsonResponse
    {
        $this->authorize('view', $studyPlan);

        $studyPlan->loadMissing('major:id,title');

        $validation = $this->importService->validate($studyPlan);

        return response()->json([
            'success' => true,
            'study_plan' => $this->serializePlan($studyPlan),
            'validation' => $validation,
        ]);
    }

    /**
     * التحقق من الخطة أو من البيانات المعدّلة دون حفظها.
     */
    public function validateData(
        Request $request,
        StudyPlan $studyPlan
    ): JsonResponse {
        $this->authorize('view', $studyPlan);

        $validated = $request->validate([
            'years' => ['sometimes', 'array'],
        ]);

        $validation = $this->importService->validate(
            $studyPlan,
            $validated['years'] ?? null,
        );

        return response()->json([
            'success' => (bool) ($validation['ok'] ?? false),
            'validation' => $validation,
        ]);
    }

    /**
     * التأكيد النهائي للخطة وحفظ المساقات.
     */
    public function confirm(
        Request $request,
        StudyPlan $studyPlan
    ): JsonResponse {
        $this->authorize('confirm', $studyPlan);

        $validated = $request->validate([
            'years' => ['sometimes', 'array'],
        ]);

        $result = $this->importService->confirm(
            $studyPlan,
            $request->user(),
            $validated['years'] ?? null,
        );

        if (!$result['validation']['ok']) {
            return response()->json([
                'success' => false,
                'message' => 'يوجد خطأ في بيانات الخطة.',
                'validation' => $result['validation'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تأكيد وحفظ الخطة الدراسية والمساقات بنجاح.',
            'study_plan' => $this->serializePlan(
                $result['study_plan']->loadMissing('major:id,title')
            ),
        ]);
    }

    /**
     * تجهيز بيانات الخطة لإرجاعها بصيغة JSON.
     */
private function serializePlan(StudyPlan $studyPlan): array
{
    $studyPlan->loadMissing('major:id,title');

    // البيانات المستخرجة من PDF أو المحفوظة بعد تأكيد الخطة.
    $years = data_get(
        $studyPlan->raw_extracted_data,
        'data.years',
        []
    );

    // إذا لم تتوفر بيانات السنوات، نستخرجها من المساقات المحفوظة.
    if (!is_array($years) || empty($years)) {

        $planCourses = $studyPlan->studyPlanCourses()
            ->with([
                'course',
                'prerequisites',
            ])
            ->orderBy('year_number')
            ->orderBy('semester_number')
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();

        $years = $planCourses
            ->groupBy('year_number')
            ->map(function ($coursesInYear, $yearNumber) {

                $semesters = $coursesInYear
                    ->groupBy('semester_number')
                    ->map(function ($coursesInSemester, $semesterNumber) {

                        $courses = $coursesInSemester
                            ->map(function ($planCourse) {

                                $totalHours =
                                    $planCourse->effective_credit_hours;

                                $theoryHours =
                                    $planCourse->theory_hours
                                    ?? $planCourse->theory_hours_override
                                    ?? $planCourse->course?->default_theory_hours
                                    ?? $totalHours;

                                $practicalHours =
                                    $planCourse->practical_hours
                                    ?? $planCourse->practical_hours_override
                                    ?? $planCourse->course?->default_practical_hours
                                    ?? 0;

                                return [
                                    'course_code' =>
                                        $planCourse->effective_code ?? '',

                                    'course_name_ar' =>
                                        $planCourse->effective_name_ar ?? '',

                                    'course_name_en' =>
                                        $planCourse->effective_name_en,

                                    'credit_hours' => [
                                        'total' => $totalHours,
                                        'theory' => $theoryHours,
                                        'practical' => $practicalHours,
                                    ],

                                    'course_type' =>
                                        $planCourse->course_type
                                        ?? $planCourse->course?->default_type
                                        ?? 'specialization',

                                    'prerequisites' =>
                                        $planCourse->prerequisites
                                            ->pluck('prerequisite_code')
                                            ->values()
                                            ->all(),
                                ];
                            })
                            ->values()
                            ->all();

                        return [
                            'semester_number' => (int) $semesterNumber,
                            'courses' => $courses,
                        ];
                    })
                    ->values()
                    ->all();

                return [
                    'year_number' => (int) $yearNumber,
                    'semesters' => $semesters,
                ];
            })
            ->values()
            ->all();
    }

    return [
        'id' => $studyPlan->id,
        'title' => $studyPlan->title,
        'major_id' => $studyPlan->major_id,
        'major' => $studyPlan->major?->title,
        'academic_year' => $studyPlan->academic_year,
        'version_label' => $studyPlan->version_label,
        'input_method' => $studyPlan->input_method,
        'status' => $studyPlan->status,
        'total_credit_hours' => $studyPlan->total_credit_hours,
        'processing_error' => $studyPlan->processing_error,
        'source_pdf_original_name' => $studyPlan->source_pdf_original_name,
        'confirmed_at' => $studyPlan->confirmed_at,
        'years' => $years,
    ];
}
}
