<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Deanship;
use App\Models\StudyPlan;
use App\Models\StudyPlanCourse;
use App\Models\StudyPlanCoursePrerequisite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrowseDeanshipsController extends Controller
{
    use ResolvesInstitution;

    /**
     * عرض العمادات والكليات التابعة لجامعة المستخدم.
     */
    public function index(Request $request): JsonResponse
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        $faculties = $this->facultiesFor($university);

        $deanships = Deanship::where('university_id', $university->id)
            ->with([
                'faculty' => fn ($query) => $query
                    ->where('university_id', $university->id),
            ])
            ->withCount('majors')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'deanships' => $deanships,
                'faculties' => $faculties,
                'is_university' => $isUniversity,
                'is_college' => $isCollege,
                'has_colleges' => $isUniversity,
            ],
        ]);
    }

    /**
     * عرض تخصصات عمادة معينة والخطط المؤكدة المرتبطة بها.
     */
    public function majors(Deanship $deanship): JsonResponse
    {
        [$university] = $this->institution();

        if ((int) $deanship->university_id !== (int) $university->id) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح بالوصول إلى هذه العمادة.',
            ], 403);
        }

        $majors = $deanship->majors()
            ->with([
                'studyPlans' => fn ($query) => $query
                    ->where('status', 'confirmed')
                    ->orderByDesc('academic_year')
                    ->select(
                        'id',
                        'major_id',
                        'academic_year',
                        'status',
                        'input_method',
                        'total_credit_hours'
                    ),
            ])
            ->select([
                'id',
                'title',
                'cover_image',
                'study_plan_image',
                'study_plan_file_url',
                'total_credit_hours',
                'min_high_school_score',
                'credit_hour_fee',
                'degree',
                'duration_years',
                'admission_rate',
                'description',
                'goals',
                'qualifications',
                'skills',
                'target_skills',
                'career_paths',
                'journey',
                'career_opportunities',
            ])
            ->get()
            ->map(function ($major) {
                return [
                    'id' => $major->id,
                    'title' => $major->title,
                    'cover_image' => $major->cover_image,
                    'study_plan_image' => $major->study_plan_image,
                    'study_plan_file_url' => $major->study_plan_file_url,
                    'total_credit_hours' => $major->total_credit_hours,
                    'min_high_school_score' => $major->min_high_school_score,
                    'credit_hour_fee' => $major->credit_hour_fee,
                    'degree' => $major->degree,
                    'duration_years' => $major->duration_years,
                    'admission_rate' => $major->admission_rate,
                    'description' => $major->description,
                    'goals' => $major->goals,
                    'qualifications' => $major->qualifications,
                    'skills' => $major->skills,
                    'target_skills' => $major->target_skills,
                    'career_paths' => $major->career_paths,
                    'journey' => $major->journey,
                    'career_opportunities' => $major->career_opportunities,

                    'study_plans' => $major->studyPlans->map(fn ($plan) => [
                        'id' => $plan->id,
                        'academic_year' => $plan->academic_year,
                        'status' => $plan->status,
                        'input_method' => $plan->input_method,
                        'total_credit_hours' => $plan->total_credit_hours,
                    ])->values(),
                ];
            });

        return response()->json([
            'success' => true,
            'deanship' => [
                'id' => $deanship->id,
                'name' => $deanship->name,
            ],
            'majors' => $majors,
        ]);
    }

    /**
     * عرض تفاصيل خطة دراسية مؤكدة تابعة للجامعة.
     */
    public function showStudyPlan(int $studyPlan): JsonResponse
    {
        [$university] = $this->institution();

        $plan = $this->browseStudyPlanQuery($university->id)
            ->with([
                'studyPlanCourses.course',
                'studyPlanCourses.prerequisites',
            ])
            ->findOrFail($studyPlan);

        return response()->json([
            'success' => true,
            'study_plan' => $this->serializeBrowseStudyPlan($plan),
        ]);
    }

    /**
     * تعديل مساق داخل خطة دراسية مؤكدة.
     */
    public function updateStudyPlanCourse(
        Request $request,
        int $studyPlan,
        int $studyPlanCourse
    ): JsonResponse {
        [$university] = $this->institution();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'name_ar' => ['required', 'string', 'max:255'],
            'credit_hours' => ['required', 'integer', 'min:0', 'max:255'],
            'course_type' => [
                'required',
                'in:specialization,college,university',
            ],
            'prerequisites' => ['nullable', 'string', 'max:1000'],
        ]);

        $planCourse = $this->currentPlanCourseQuery(
            $university->id,
            $studyPlan
        )
            ->with('studyPlan')
            ->findOrFail($studyPlanCourse);

        $studyPlanModel = $planCourse->studyPlan;

        $prerequisiteCodes = collect(
            preg_split('/[,،]+/u', $validated['prerequisites'] ?? '') ?: []
        )
            ->map(fn ($code) => strtoupper(
                str_replace(' ', '', trim($code))
            ))
            ->filter()
            ->unique()
            ->values();

        DB::transaction(function () use (
            $planCourse,
            $studyPlanModel,
            $validated,
            $prerequisiteCodes
        ) {
            $planCourse->update([
                'code' => strtoupper(
                    str_replace(' ', '', trim($validated['code']))
                ),
                'name_ar' => trim($validated['name_ar']),
                'credit_hours' => $validated['credit_hours'],
                'course_type' => $validated['course_type'],
            ]);

            $planCourse->prerequisites()->delete();

            $codeMap = $studyPlanModel->studyPlanCourses()
                ->with('course')
                ->get()
                ->keyBy(fn ($course) => strtoupper(
                    str_replace(
                        ' ',
                        '',
                        (string) $course->effective_code
                    )
                ));

            foreach ($prerequisiteCodes as $code) {
                $planCourse->prerequisites()->create([
                    'prerequisite_code' => $code,
                    'prerequisite_study_plan_course_id' =>
                        $codeMap->get($code)?->id,
                ]);
            }

            StudyPlanCoursePrerequisite::where(
                'prerequisite_study_plan_course_id',
                $planCourse->id
            )->update([
                'prerequisite_code' => $planCourse->code,
            ]);

            $this->refreshPlanCreditHours($studyPlanModel);
        });

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المساق بنجاح.',
        ]);
    }

    /**
     * حذف مساق من خطة دراسية مؤكدة.
     */
    public function deleteStudyPlanCourse(
        int $studyPlan,
        int $studyPlanCourse
    ): JsonResponse {
        [$university] = $this->institution();

        $planCourse = $this->currentPlanCourseQuery(
            $university->id,
            $studyPlan
        )
            ->with('studyPlan')
            ->findOrFail($studyPlanCourse);

        $studyPlanModel = $planCourse->studyPlan;

        DB::transaction(function () use ($planCourse, $studyPlanModel) {
            $planCourse->delete();

            $this->refreshPlanCreditHours($studyPlanModel);
        });

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المساق بنجاح.',
        ]);
    }

    /**
     * جلب الخطط المؤكدة التابعة لجامعة محددة.
     */
    private function browseStudyPlanQuery(int $universityId)
    {
        return StudyPlan::where('university_id', $universityId)
            ->where('status', 'confirmed')
            ->whereHas(
                'major.deanship',
                fn ($deanship) => $deanship->where(
                    'university_id',
                    $universityId
                )
            );
    }

    /**
     * التأكد أن المساق تابع لخطة مؤكدة ولجامعة المستخدم الحالية.
     */
    private function currentPlanCourseQuery(
        int $universityId,
        int $studyPlanId
    ) {
        return StudyPlanCourse::where('study_plan_id', $studyPlanId)
            ->whereHas('studyPlan', fn ($query) => $query
                ->where('university_id', $universityId)
                ->where('status', 'confirmed')
                ->whereHas(
                    'major.deanship',
                    fn ($deanship) => $deanship->where(
                        'university_id',
                        $universityId
                    )
                )
            );
    }

    /**
     * تحويل الخطة إلى بنية السنوات والفصول والمساقات.
     */
    private function serializeBrowseStudyPlan(StudyPlan $studyPlan): array
    {
        $years = $studyPlan->studyPlanCourses
            ->groupBy('year_number')
            ->map(fn ($yearCourses, $yearNumber) => [
                'year_number' => (int) $yearNumber,

                'semesters' => $yearCourses
                    ->groupBy('semester_number')
                    ->map(fn ($semesterCourses, $semesterNumber) => [
                        'semester_number' => (int) $semesterNumber,

                        'courses' => $semesterCourses
                            ->map(fn ($planCourse) => [
                                'study_plan_course_id' => $planCourse->id,
                                'course_code' => $planCourse->effective_code,
                                'course_name_ar' => $planCourse->effective_name_ar,
                                'course_name_en' => $planCourse->effective_name_en,

                                'credit_hours' => [
                                    'total' => $planCourse->effective_credit_hours,

                                    'theory' =>
                                        $planCourse->theory_hours
                                        ?? $planCourse->theory_hours_override
                                        ?? $planCourse->course?->default_theory_hours
                                        ?? 0,

                                    'practical' =>
                                        $planCourse->practical_hours
                                        ?? $planCourse->practical_hours_override
                                        ?? $planCourse->course?->default_practical_hours
                                        ?? 0,
                                ],

                                'course_type' => $planCourse->course_type
                                    ?? $planCourse->course?->default_type
                                    ?? 'specialization',

                                'prerequisites' => $planCourse->prerequisites
                                    ->pluck('prerequisite_code')
                                    ->values()
                                    ->all(),
                            ])
                            ->values()
                            ->all(),
                    ])
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();

        return [
            'id' => $studyPlan->id,
            'academic_year' => $studyPlan->academic_year,
            'input_method' => $studyPlan->input_method,
            'status' => $studyPlan->status,
            'total_credit_hours' => $studyPlan->total_credit_hours,
            'years' => $years,
        ];
    }

    /**
     * إعادة حساب الساعات المعتمدة للخطة بعد تعديل أو حذف مساق.
     */
    private function refreshPlanCreditHours(StudyPlan $studyPlan): void
    {
        $total = $studyPlan->studyPlanCourses()
            ->with('course')
            ->get()
            ->sum(fn ($course) => $course->effective_credit_hours);

        $studyPlan->update([
            'total_credit_hours' => $total,
        ]);
    }
}
