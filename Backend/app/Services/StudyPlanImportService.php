<?php

namespace App\Services;

use App\Exceptions\AIServiceException;
use App\Models\Major;
use App\Models\StudyPlan;
use App\Models\StudyPlanCourse;
use App\Models\StudyPlanCoursePrerequisite;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * الخدمة المسؤولة عن دورة حياة استيراد الخطة الدراسية:
 *
 * Upload
 *   ↓
 * Process (AI)
 *   ↓
 * Validate
 *   ↓
 * Review
 *   ↓
 * Confirm
 *   ↓
 * Save
 *
 * ملاحظة:
 * المقررات الجديدة يتم تخزين بياناتها مباشرة داخل study_plan_courses.
 *
 * course_id يبقى في الجدول لدعم البيانات القديمة الموجودة مسبقًا،
 * لكنه لم يعد شرطًا لحفظ المقرر الجديد.
 */
class StudyPlanImportService
{
    private const COURSE_TYPE_MAP = [
        'تخصص' => 'specialization',
        'كلية' => 'college',
        'جامعة' => 'university',
        'specialization' => 'specialization',
        'college' => 'college',
        'university' => 'university',
    ];

    public function __construct(
        private readonly AIServiceClient $aiClient,
        private readonly StudyPlanValidationService $validator,
    ) {
    }

    public function uploadAndProcess(
        UploadedFile $file,
        Major $major,
        User $uploadedBy,
        int $academicYear,
        bool $strict = false
    ): StudyPlan {
        if (!$major->faculty_id && !$major->deanship_id) {
            throw new RuntimeException(
                'التخصص غير مربوط بأي كلية أو عمادة، لا يمكن تحديد الجامعة.'
            );
        }

        $universityId = $major->faculty_id
            ? $major->faculty->university_id
            : $major->deanship->university_id;

        $safeFilename = Str::uuid()->toString() . '.pdf';
        $storedPath = "study-plans/{$universityId}/{$major->id}/{$safeFilename}";

        Storage::disk('local')->put(
            $storedPath,
            file_get_contents($file->getRealPath())
        );

        $studyPlan = StudyPlan::where('major_id', $major->id)
            ->where('academic_year', $academicYear)
            ->first();

        $planData = [
            'major_id'                 => $major->id,
            'university_id'            => $universityId,
            'academic_year'            => $academicYear,
            'source_pdf_path'          => $storedPath,
            'source_pdf_original_name' => $file->getClientOriginalName(),
            'input_method'             => 'ai',
            'status'                   => 'pending',
            'uploaded_by'              => $uploadedBy->id,
        ];

        if ($studyPlan) {
            $oldPath = $studyPlan->source_pdf_path;
            $studyPlan->update($planData);

            if ($oldPath && $oldPath !== $storedPath) {
                Storage::disk('local')->delete($oldPath);
            }
        } else {
            $studyPlan = StudyPlan::create($planData);
        }

        Log::info('StudyPlan: upload received', [
            'study_plan_id' => $studyPlan->id,
            'major_id'      => $major->id,
        ]);

        $this->process($studyPlan, $strict);

        return $studyPlan->fresh();
    }

    /**
     * إنشاء أو تحديث خطة يدوية ثم تمريرها إلى نفس مسار التحقق والتأكيد
     * المستخدم للخطة المستخرجة من AI.
     */
    public function saveManual(
        Major $major,
        User $uploadedBy,
        int $academicYear,
        array $years
    ): StudyPlan {
        if (!$major->faculty_id && !$major->deanship_id) {
            throw new RuntimeException(
                'التخصص غير مربوط بأي كلية أو عمادة، لا يمكن تحديد الجامعة.'
            );
        }

        $universityId = $major->faculty_id
            ? $major->faculty->university_id
            : $major->deanship->university_id;

        $normalizedYears = $this->normalizeManualYears($years);
        $validation = $this->validator->validate([
            'data' => ['years' => $normalizedYears],
        ], $major);

        if (!$validation['ok']) {
            throw ValidationException::withMessages([
                'years' => $validation['errors'],
            ]);
        }

        $totalHours = collect($normalizedYears)
            ->flatMap(fn ($year) => $year['semesters'] ?? [])
            ->flatMap(fn ($semester) => $semester['courses'] ?? [])
            ->sum(fn ($course) => (int) $course['credit_hours']);

        $studyPlan = StudyPlan::firstOrNew([
            'major_id' => $major->id,
            'academic_year' => $academicYear,
        ]);

        if ($studyPlan->exists && $studyPlan->source_pdf_path) {
            Storage::disk('local')->delete($studyPlan->source_pdf_path);
        }

        $studyPlan->fill([
            'university_id' => $universityId,
            'title' => 'خطة ' . $academicYear,
            'source_pdf_path' => null,
            'source_pdf_original_name' => null,
            'input_method' => 'manual',
            'status' => 'extracted',
            'processing_error' => null,
            'raw_extracted_data' => [
                'data' => ['years' => $normalizedYears],
                'statistics' => ['total_courses' => collect($normalizedYears)
                    ->flatMap(fn ($year) => $year['semesters'] ?? [])
                    ->flatMap(fn ($semester) => $semester['courses'] ?? [])
                    ->count()],
            ],
            'total_credit_hours' => $totalHours,
            'uploaded_by' => $uploadedBy->id,
        ]);
        $studyPlan->save();

        $result = $this->confirm($studyPlan, $uploadedBy, $normalizedYears);

        if (!$result['validation']['ok']) {
            throw ValidationException::withMessages([
                'years' => $result['validation']['errors'],
            ]);
        }

        return $result['study_plan']->fresh();
    }

    public function process(
        StudyPlan $studyPlan,
        bool $strict = false
    ): StudyPlan {
        $studyPlan->update([
            'status' => 'processing',
            'processing_error' => null,
        ]);

        Log::info('StudyPlan: processing started', [
            'study_plan_id' => $studyPlan->id,
        ]);

        try {
            $result = $this->aiClient->parseStudyPlan(
                storedPath: $studyPlan->source_pdf_path,
                originalName: $studyPlan->source_pdf_original_name,
                universityId: null,
                strict: $strict,
            );
        } catch (AIServiceException $e) {
            $studyPlan->update([
                'status'           => 'failed',
                'processing_error' => $e->getMessage(),
            ]);

            Log::error('StudyPlan: processing failed', [
                'study_plan_id' => $studyPlan->id,
                'error'         => $e->getMessage(),
            ]);

            return $studyPlan->fresh();
        }

        $success = (bool) ($result['success'] ?? false);
        $data = $result['data'] ?? null;
        $errors = $result['errors'] ?? [];

        if (!$success || !$data) {
            $studyPlan->update([
                'status'             => 'failed',
                'processing_error'   => implode(' | ', $errors)
                    ?: 'فشل الاستخراج دون سبب محدد.',
                'raw_extracted_data' => $result,
            ]);

            Log::warning('StudyPlan: AI extraction unsuccessful', [
                'study_plan_id' => $studyPlan->id,
                'errors_count'  => count($errors),
            ]);

            return $studyPlan->fresh();
        }

        $studyPlan->update([
            'status'             => 'extracted',
            'raw_extracted_data' => $result,
            'total_credit_hours' => $data['program']['total_credit_hours'] ?? null,
            'version_label'      => $data['approval']['version'] ?? null,
            'ucas_code'          => $data['approval']['ucas_code'] ?? null,
            'title'              => $studyPlan->title
                ?? ('خطة ' . $studyPlan->academic_year),
        ]);

        Log::info('StudyPlan: extraction completed', [
            'study_plan_id' => $studyPlan->id,
            'courses_count' => $data['statistics']['total_courses'] ?? null,
            'warnings'      => count($result['warnings'] ?? []),
        ]);

        return $studyPlan->fresh();
    }

    /**
     * تشغيل الفاليديشن بدون تعديل قاعدة البيانات.
     */
    public function validate(
        StudyPlan $studyPlan,
        ?array $editedYears = null
    ): array {
        $raw = $studyPlan->raw_extracted_data ?? [];

        if ($editedYears !== null) {
            $raw['data']['years'] = $editedYears;
        }

        return $this->validator->validate(
            $raw,
            $studyPlan->major
        );
    }

    /**
     * تأكيد الخطة نهائيًا وحفظ المقررات.
     */
    public function confirm(
        StudyPlan $studyPlan,
        User $confirmedBy,
        ?array $editedYears = null
    ): array {
        @set_time_limit(300);

        $years = $editedYears
            ?? ($studyPlan->raw_extracted_data['data']['years'] ?? []);

        if (empty($years)) {
            throw new RuntimeException(
                'لا توجد بيانات مقررات لحفظها.'
            );
        }

        $normalizedYears = [];
        $totalCalculatedHours = 0;

        foreach ($years as $yIdx => $year) {
            $yNum = isset($year['year_number'])
                ? (int) $year['year_number']
                : ($yIdx + 1);

            $normalizedSemesters = [];

            foreach ($year['semesters'] ?? [] as $sIdx => $semester) {
                $sNum = isset($semester['semester_number'])
                    ? (int) $semester['semester_number']
                    : ($sIdx + 1);

                $normalizedCourses = [];

                foreach ($semester['courses'] ?? [] as $cIdx => $courseData) {
                    $cCode = strtoupper(
                        str_replace(
                            ' ',
                            '',
                            trim((string) ($courseData['course_code'] ?? ''))
                        )
                    );

                    if ($cCode === '') {
                        continue;
                    }

                    $cName = trim(
                        (string) ($courseData['course_name_ar'] ?? '')
                    );

                    $h = $courseData['credit_hours'] ?? 0;

                    $totH = is_numeric($h)
                        ? (int) $h
                        : (int) ($h['total'] ?? 0);

                    $theoH = is_array($h)
                        ? (int) ($h['theory'] ?? $totH)
                        : $totH;

                    $pracH = is_array($h)
                        ? (int) ($h['practical'] ?? 0)
                        : 0;

                    $cType = $courseData['course_type']
                        ?? 'specialization';

                    $prereqs = $courseData['prerequisites'] ?? [];

                    if (is_string($prereqs)) {
                        $prereqs = array_filter(
                            array_map(
                                'trim',
                                explode(',', $prereqs)
                            )
                        );
                    }

                    $totalCalculatedHours += $totH;

                    $normalizedCourses[] = [
                        'course_code' => $cCode,
                        'course_name_ar' => $cName,
                        'course_name_en' =>
                            $courseData['course_name_en'] ?? null,

                        'credit_hours' => [
                            'total' => $totH,
                            'theory' => $theoH,
                            'practical' => $pracH,
                        ],

                        'course_type' => $cType,
                        'prerequisites' => array_values((array) $prereqs),

                        'year_number' => $yNum,
                        'semester_number' => $sNum,
                    ];
                }

                $normalizedSemesters[] = [
                    'semester_number' => $sNum,
                    'courses' => $normalizedCourses,
                ];
            }

            $normalizedYears[] = [
                'year_number' => $yNum,
                'semesters' => $normalizedSemesters,
            ];
        }

        // Step 5: Validation قبل الحفظ
        $validation = $this->validator->validate([
            'data' => [
                'years' => $normalizedYears,
            ]
        ], $studyPlan->major);

        if (!$validation['ok']) {
            Log::warning(
                'StudyPlan: confirm blocked by validation errors',
                [
                    'study_plan_id' => $studyPlan->id,
                    'errors_count'  => count($validation['errors']),
                ]
            );

            return [
                'study_plan' => $studyPlan,
                'validation' => $validation,
            ];
        }

        Log::info('StudyPlan: saving started', [
            'study_plan_id' => $studyPlan->id,
        ]);

        DB::statement("SET statement_timeout = '60s'");

        DB::transaction(function () use (
            $studyPlan,
            $confirmedBy,
            $normalizedYears,
            $totalCalculatedHours
        ) {
            // جعل الخطة الجديدة هي الحالية
            StudyPlan::where('major_id', $studyPlan->major_id)
                ->where('id', '!=', $studyPlan->id)
                ->update(['is_current' => 'false']);

            // في حالة إعادة التأكيد نحذف المقررات السابقة
            $studyPlan->studyPlanCourses()->delete();

            $prerequisitesQueue = [];

            foreach ($normalizedYears as $year) {
                foreach ($year['semesters'] ?? [] as $semester) {
                    foreach (
                        $semester['courses'] ?? []
                        as $index => $courseData
                    ) {
                        $spCourse = $this->saveCourseRow(
                            $studyPlan,
                            $courseData,
                            $index
                        );

                        if (!empty($courseData['prerequisites'])) {
                            $prerequisitesQueue[] = [
                                'study_plan_course_id' => $spCourse->id,
                                'codes' => $courseData['prerequisites'],
                            ];
                        }
                    }
                }
            }

            $this->linkPrerequisites(
                $studyPlan,
                $prerequisitesQueue
            );

            $raw = $studyPlan->raw_extracted_data ?? [];

            if (
                !isset($raw['data'])
                || !is_array($raw['data'])
            ) {
                $raw['data'] = [];
            }

            $raw['data']['years'] = $normalizedYears;

<<<<<<< HEAD
            $updateData = [
                'status'              => 'confirmed',
                'is_current'          => 'true',
                'total_credit_hours'  => $totalCalculatedHours,
                'confirmed_by'        => $confirmedBy->id,
                'confirmed_at'        => now(),
                'raw_extracted_data'  => $raw,
            ];

            $studyPlan->update($updateData);
=======
            $studyPlan->update([
                'status' => 'confirmed',
                'is_current' => true,
                'total_credit_hours' => $totalCalculatedHours,
                'confirmed_by' => $confirmedBy->id,
                'confirmed_at' => now(),
                'raw_extracted_data' => $raw,
            ]);
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        });

        Log::info('StudyPlan: saving completed', [
            'study_plan_id' => $studyPlan->id,
        ]);

        return [
            'study_plan' => $studyPlan->fresh(),
            'validation' => $validation,
        ];
    }

    /**
     * حفظ المقرر مباشرة داخل study_plan_courses.
     *
     * لا يعتمد الفلو الجديد على جدول courses.
     *
     * course_id يبقى NULL للمقررات الجديدة.
     */
    private function saveCourseRow(
        StudyPlan $studyPlan,
        array $courseData,
        int $orderIndex
    ): StudyPlanCourse {
        $code = strtoupper(
            str_replace(
                ' ',
                '',
                trim((string) ($courseData['course_code'] ?? ''))
            )
        );

        if (
            $code === ''
            || empty($courseData['course_name_ar'])
        ) {
            throw new RuntimeException(
                'بيانات مقرر ناقصة (رمز أو اسم): '
                . json_encode(
                    $courseData,
                    JSON_UNESCAPED_UNICODE
                )
            );
        }

        $hours = $courseData['credit_hours'] ?? 0;

        $totalHours = is_numeric($hours)
            ? (int) $hours
            : (int) ($hours['total'] ?? 0);

        $theoryHours = is_array($hours)
            ? (int) ($hours['theory'] ?? $totalHours)
            : $totalHours;

        $practicalHours = is_array($hours)
            ? (int) ($hours['practical'] ?? 0)
            : 0;

        $typeRaw = $courseData['course_type']
            ?? 'specialization';

        $type = self::COURSE_TYPE_MAP[$typeRaw]
            ?? 'specialization';

        return StudyPlanCourse::create([
            'study_plan_id' => $studyPlan->id,

            // المقرر الجديد لا يحتاج Course Bank
            'course_id' => null,

            'code' => $code,
            'name_ar' => trim(
                (string) $courseData['course_name_ar']
            ),
            'name_en' => $courseData['course_name_en'] ?? null,

            'credit_hours' => $totalHours,
            'course_type' => $type,
            'theory_hours' => $theoryHours,
            'practical_hours' => $practicalHours,

            'year_number' => (int) (
                $courseData['year_number'] ?? 1
            ),

            'semester_number' => (int) (
                $courseData['semester_number'] ?? 1
            ),

            'order_index' => $orderIndex,
        ]);
    }

    /**
     * ربط المتطلبات السابقة داخل نفس الخطة.
     *
     * نعتمد على code الموجود مباشرة في study_plan_courses،
     * مع fallback للبيانات القديمة المرتبطة بـ courses.
     */
    private function linkPrerequisites(
        StudyPlan $studyPlan,
        array $queue
    ): void {
        $codeMap = $studyPlan->studyPlanCourses()
            ->with('course:id,code')
            ->get()
            ->keyBy(
                fn ($spc) => strtoupper(
                    str_replace(
                        ' ',
                        '',
                        (string) $spc->effective_code
                    )
                )
            );

        foreach ($queue as $item) {
            foreach ($item['codes'] as $rawCode) {
                $prereqCode = strtoupper(
                    str_replace(
                        ' ',
                        '',
                        trim($rawCode)
                    )
                );

                if ($prereqCode === '') {
                    continue;
                }

                StudyPlanCoursePrerequisite::create([
                    'study_plan_course_id' => $item['study_plan_course_id'],

                    'prerequisite_code' => $prereqCode,

                    'prerequisite_study_plan_course_id'
                        => $codeMap->get($prereqCode)?->id,
                ]);
            }
        }
    }


private function normalizeManualYears(array $years): array
{
    return array_values(array_map(
        function (array $year, int $yearIndex): array {
            $yearNumber = (int) ($year['year_number'] ?? ($yearIndex + 1));

            return [
                'year_number' => $yearNumber,
                'semesters' => array_values(array_map(
                    function (array $semester, int $semesterIndex): array {
                        return [
                            'semester_number' => (int) (
                                $semester['semester_number'] ?? ($semesterIndex + 1)
                            ),
                            'courses' => array_values(array_map(
                                function (array $course): array {
                                    return [
                                        'course_code' => strtoupper(
                                            str_replace(
                                                ' ',
                                                '',
                                                trim((string) ($course['course_code'] ?? ''))
                                            )
                                        ),
                                        'course_name_ar' => trim(
                                            (string) ($course['course_name_ar'] ?? '')
                                        ),
                                        'course_name_en' => $course['course_name_en'] ?? null,
                                        'credit_hours' => (int) ($course['credit_hours'] ?? 0),
                                        'course_type' => $course['course_type'] ?? 'specialization',
                                        'prerequisites' => array_values(
                                            (array) ($course['prerequisites'] ?? [])
                                        ),
                                    ];
                                },
                                $semester['courses'] ?? []
                            )),
                        ];
                    },
                    // ✅ الإصلاح: كانت ناقصة array ثاني (المفاتيح) يطابق
                    // الباراميتر الثاني ($semesterIndex) بالـ closure.
                    // من دونها PHP يرمي "Too few arguments... 1 passed and
                    // exactly 2 expected".
                    $year['semesters'] ?? [],
                    array_keys($year['semesters'] ?? [])
                )),
            ];
        },
        $years,
        array_keys($years)
    ));
}
}
