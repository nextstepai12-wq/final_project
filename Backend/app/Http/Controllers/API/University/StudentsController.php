<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use App\Models\Major;
use App\Models\StudentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * عرض طلاب الجامعة الحالية مع بيانات الفلاتر.
     */
    public function index(Request $request): JsonResponse
    {
        $university = $request->user()->university;

        abort_if(
            !$university,
            403,
            'لا توجد جامعة مرتبطة بهذا الحساب.'
        );

        $universityId = $university->id;

        // الكليات التابعة للجامعة.
        $faculties = Faculty::where('university_id', $universityId)
            ->get(['id', 'name'])
            ->map(fn ($faculty) => [
                'id' => $faculty->id,
                'name' => $faculty->name,
            ])
            ->values();

        // العمادات التابعة للجامعة.
        $deanships = Deanship::where('university_id', $universityId)
            ->get(['id', 'faculty_id', 'name'])
            ->map(fn ($deanship) => [
                'id' => $deanship->id,
                'college_id' => $deanship->faculty_id,
                'name' => $deanship->name,
            ])
            ->values();

        // التخصصات مجمعة حسب العمادة.
        $majorsByDeanship = Major::whereIn(
                'deanship_id',
                $deanships->pluck('id')
            )
            ->get(['id', 'deanship_id', 'title'])
            ->groupBy('deanship_id')
            ->map(fn ($group) => $group
                ->map(fn ($major) => [
                    'id' => $major->id,
                    'title' => $major->title,
                ])
                ->values()
            );

        // جلب طلاب الجامعة الحالية فقط.
        $students = StudentProfile::where(
                'current_university_id',
                $universityId
            )
            ->with([
                'user:id,name',

                'currentMajor' => fn ($query) => $query
                    ->whereHas(
                        'deanship',
                        fn ($deanship) => $deanship->where(
                            'university_id',
                            $universityId
                        )
                    )
                    ->select('id', 'title', 'deanship_id'),
            ])
            ->get()
            ->map(fn ($student) => [
                'id' => $student->id,

                'name' => $student->user->name ?? '-',

                // بديل مؤقت إلى حين إضافة student_number.
                'universityId' => $student->user_id,

                'majorId' => $student->currentMajor?->id,

                'major' => $student->currentMajor?->title ?? '-',

                'deanshipId' => $student->currentMajor?->deanship_id,

                'level' => $student->academic_level ?? '-',

                'gpa' => $student->gpa !== null
                    ? (float) $student->gpa
                    : 0,

                'enrolled' => $student->created_at?->format('Y-m-d'),
            ])
            ->values();

        $isUniversity = $faculties->isNotEmpty();

        return response()->json([
            'success' => true,

            'data' => [
                'students' => $students,
                'faculties' => $faculties,
                'deanships' => $deanships,
                'majors_by_deanship' => $majorsByDeanship,

                'is_university' => $isUniversity,
                'is_college' => !$isUniversity,
                'university_has_colleges' => $isUniversity,
            ],

            'meta' => [
                'total_students' => $students->count(),
            ],
        ]);
    }
}
