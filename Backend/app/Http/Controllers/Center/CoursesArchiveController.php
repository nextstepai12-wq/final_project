<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CoursesArchiveController extends CenterController
{
    public function __invoke(): Response
    {
        $center = $this->center();
        $archivedCourses = DB::table('center_courses as courses')
            ->where('courses.center_id', $center->id)
            ->where(function ($query) {
                $query->where('courses.status', 'archived')
                    ->orWhere(function ($query) {
                        $query->whereNotNull('courses.ends_at')
                            ->where('courses.ends_at', '<', now());
                    });
            })
            ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
            ->select(
                'courses.*',
                DB::raw('COUNT(enrollments.id) as enrollment_count'),
                DB::raw("COUNT(CASE WHEN enrollments.status = 'completed' THEN 1 END) as completed_enrollment_count")
            )
            ->groupBy('courses.id')
            ->orderByDesc('courses.ends_at')
            ->paginate(25)->withQueryString();
        $archivedCourseCount = $archivedCourses->total();
        $archivedGraduateCount = $archivedCourses->getCollection()->sum('completed_enrollment_count');

        return response()->view('center.courses-archive', compact(
            'center',
            'archivedCourses',
            'archivedCourseCount',
            'archivedGraduateCount'
        ));
    }
}
