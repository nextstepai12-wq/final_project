<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends CenterController
{
    public function __invoke(): Response
    {
        $center = $this->center();
        $courses = DB::table('center_courses as courses')
            ->where('courses.center_id', $center->id)
            ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
            ->select('courses.*')
            ->selectRaw('COUNT(enrollments.id) as enrollment_count')
            ->groupBy('courses.id')
            ->orderByDesc('courses.created_at')
            ->get();
        $courseCount = $courses->count();
        $activeCourseCount = $courses->where('status', 'published')->count();
        $studentCount = DB::table('center_students')->where('center_id', $center->id)->count();
        $reviewQuery = DB::table('center_reviews')->where('center_id', $center->id)->whereNotNull('rating');
        $reviewCount = $reviewQuery->count();
        $averageRating = $reviewCount > 0 ? round((float) $reviewQuery->avg('rating'), 2) : null;

        return response()->view('center.profile', compact(
            'center',
            'courses',
            'courseCount',
            'activeCourseCount',
            'studentCount',
            'reviewCount',
            'averageRating'
        ));
    }
}
