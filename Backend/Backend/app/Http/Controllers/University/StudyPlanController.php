<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyPlanRequest;
use App\Models\Major;
use App\Models\StudyPlan;
use App\Services\StudyPlanImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ==============================================================================
 * StudyPlanController — إدارة استيراد الخطط الدراسية (University Panel)
 * ==============================================================================
 * كل Method هون يمر أولًا عبر UniversityMiddleware (role=university + university_id
 * موجود) المطبّق بمجموعة الراوت الأب بـweb.php، ثم StudyPlanPolicy للتأكد من
 * ملكية المورد تحديدًا (هل هذا major/study_plan تابع فعلًا لجامعة المستخدم).
 */
class StudyPlanController extends Controller
{
    public function __construct(
        private readonly StudyPlanImportService $importService,
    ) {
    }

    /**
     * عرض كل الخطط الدراسية الخاصة بجامعة المستخدم الحالي فقط.
     */
    public function index()
    {
        $studyPlans = StudyPlan::where('university_id', auth()->user()->university_id)
            ->with(['major:id,title', 'uploadedBy:id,name'])
            ->latest()
            ->paginate(20);

        return view('university.study-plans.index', compact('studyPlans'));
    }

    /**
     * فورم رفع خطة دراسية جديدة.
     */
    public function create()
    {
        // فقط تخصصات تابعة لجامعة المستخدم الحالي (عبر faculty أو deanship)
        $majors = Major::whereHas('faculty', function ($q) {
                $q->where('university_id', auth()->user()->university_id);
            })
            ->orWhereHas('deanship', function ($q) {
                $q->where('university_id', auth()->user()->university_id);
            })
            ->get(['id', 'title']);

        return view('university.study-plans.create', compact('majors'));
    }

    /**
     * استقبال الملف، تخزينه، وإرساله فورًا لـAi_Services عبر StudyPlanImportService.
     */
    public function store(StoreStudyPlanRequest $request)
    {
        $major = Major::findOrFail($request->validated('major_id'));

        // فحص ملكية: هل هذا التخصص فعليًا تابع لجامعة المستخدم؟
        $this->authorize('view', $major);

        $studyPlan = $this->importService->uploadAndProcess(
            file: $request->file('file'),
            major: $major,
            uploadedBy: auth()->user(),
            academicYear: (int) $request->validated('academic_year'),
            strict: (bool) $request->boolean('strict'),
        );

        return redirect()
            ->route('university.study-plans.review', $studyPlan)
            ->with('status', $studyPlan->status === 'failed'
                ? 'فشلت معالجة الملف: ' . $studyPlan->processing_error
                : 'تم استخراج الخطة بنجاح، راجع البيانات قبل التأكيد.');
    }

    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'major_id' => ['required', 'integer', 'exists:majors,id'],
            'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'strict' => ['sometimes', 'boolean'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'major_id.required' => 'يجب حفظ التخصص أولًا قبل استخراج الخطة.',
            'academic_year.required' => 'يجب تحديد السنة الدراسية للخطة.',
            'file.required' => 'يجب إرفاق ملف الخطة الدراسية.',
            'file.mimes' => 'يجب أن يكون الملف بصيغة PDF فقط.',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 20 ميجابايت.',
        ]);

        $major = Major::findOrFail($validated['major_id']);
        $this->authorize('view', $major);

        $studyPlan = $this->importService->uploadAndProcess(
            file: $request->file('file'),
            major: $major,
            uploadedBy: auth()->user(),
            academicYear: (int) $validated['academic_year'],
            strict: (bool) $request->boolean('strict'),
        );

        if ($studyPlan->status === 'failed') {
            return response()->json([
                'success' => false,
                'message' => $studyPlan->processing_error ?: 'فشل استخراج الخطة من الملف.',
                'study_plan_id' => $studyPlan->id,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'study_plan' => $this->serializePlan($studyPlan),
        ]);
    }

    public function manual(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'major_id' => ['required', 'integer', 'exists:majors,id'],
            'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'years' => ['required', 'array', 'min:1'],
            'years.*.year_number' => ['required', 'integer', 'min:1', 'max:10'],
            'years.*.semesters' => ['required', 'array', 'min:1'],
            'years.*.semesters.*.semester_number' => ['required', 'integer', 'min:1', 'max:6'],
            'years.*.semesters.*.courses' => ['required', 'array', 'min:1'],
            'years.*.semesters.*.courses.*.course_code' => ['required', 'string', 'max:50'],
            'years.*.semesters.*.courses.*.course_name_ar' => ['required', 'string', 'min:2', 'max:255'],
            'years.*.semesters.*.courses.*.credit_hours' => ['required', 'integer', 'min:1', 'max:99'],
            'years.*.semesters.*.courses.*.prerequisites' => ['nullable', 'array'],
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
            uploadedBy: auth()->user(),
            academicYear: (int) $validated['academic_year'],
            years: $validated['years'],
        );

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ الخطة الدراسية اليدوية.',
            'study_plan' => $this->serializePlan($studyPlan),
        ]);
    }

    /**
     * شاشة مراجعة البيانات المستخرجة قبل التأكيد النهائي.
     */
    public function review(StudyPlan $studyPlan)
    {
        $this->authorize('view', $studyPlan);

        $studyPlan->load(['major', 'studyPlanCourses.course', 'studyPlanCourses.prerequisites']);

        $validation = $this->importService->validate($studyPlan);

        return view('university.study-plans.review', compact('studyPlan', 'validation'));
    }

    /**
     * تشغيل فحص الفاليديشن فقط (AJAX) بدون حفظ — يُستخدم لو المستخدم عدّل
     * بيانات بشاشة المراجعة وبده يتأكد قبل ما يضغط تأكيد نهائي.
     */
    public function validateData(Request $request, StudyPlan $studyPlan): JsonResponse
    {
        $this->authorize('view', $studyPlan);

        $editedYears = $request->input('years'); // null لو ما عدّل المستخدم شي

        $validation = $this->importService->validate($studyPlan, $editedYears);

        return response()->json($validation);
    }

    /**
     * التأكيد النهائي وحفظ المقررات فعليًا بالجداول (courses/study_plan_courses/...).
     */
    public function confirm(Request $request, StudyPlan $studyPlan)
    {
        @set_time_limit(300);
        $this->authorize('confirm', $studyPlan);

        $editedYears = $request->input('years'); // null لو ما عدّل المستخدم شي

        $result = $this->importService->confirm($studyPlan, auth()->user(), $editedYears);

        if (!$result['validation']['ok']) {
            return back()
                ->withErrors(['validation' => $result['validation']['errors']])
                ->with('warnings', $result['validation']['warnings'])
                ->withInput();
        }

        return redirect()
            ->route('university.study-plans.review', $studyPlan)
            ->with('status', 'تم حفظ وتأكيد الخطة الدراسية والمقررات بنجاح.');
    }

    public function confirmJson(Request $request, StudyPlan $studyPlan): JsonResponse
    {
        $this->authorize('confirm', $studyPlan);

        $result = $this->importService->confirm(
            $studyPlan,
            auth()->user(),
            $request->input('years')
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
            'message' => 'تم تأكيد وحفظ الخطة الدراسية.',
            'study_plan' => $this->serializePlan($result['study_plan']),
        ]);
    }

    private function serializePlan(StudyPlan $studyPlan): array
    {
        return [
            'id' => $studyPlan->id,
            'academic_year' => $studyPlan->academic_year,
            'input_method' => $studyPlan->input_method,
            'status' => $studyPlan->status,
            'total_credit_hours' => $studyPlan->total_credit_hours,
            'years' => data_get($studyPlan->raw_extracted_data, 'data.years', []),
        ];
    }





    /**
 * بيانات الخطة لعرضها بمودال مختصر (بدون رفع ملف جديد).
 */
public function showJson(StudyPlan $studyPlan): JsonResponse
{
    $this->authorize('view', $studyPlan);

    $validation = $this->importService->validate($studyPlan);

    return response()->json([
        'success' => true,
        'study_plan' => $this->serializePlan($studyPlan),
        'validation' => $validation,
    ]);
}
}
