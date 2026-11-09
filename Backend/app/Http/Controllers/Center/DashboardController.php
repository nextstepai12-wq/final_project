<?php

namespace App\Http\Controllers\Center;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends CenterController
{
    public function __invoke(): Response
    {
        $center = $this->center();

        $centerUserCount = User::query()->where('center_id', $center->id)->count();
        $centerCourseCount = DB::table('center_courses')->where('center_id', $center->id)->count();
        $centerCourses = DB::table('center_courses as courses')
            ->where('courses.center_id', $center->id)
            ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
            ->select('courses.id', 'courses.title', 'courses.category', 'courses.status')
            ->selectRaw('COUNT(enrollments.id) as enrollment_count')
            ->groupBy('courses.id', 'courses.title', 'courses.category', 'courses.status')
            ->orderByDesc('courses.created_at')
            ->limit(6)
            ->get();
        $centerEnrollmentCount = DB::table('center_enrollments as enrollments')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)
            ->count();
        $centerCompletedEnrollmentCount = DB::table('center_enrollments as enrollments')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)
            ->where('enrollments.status', 'completed')
            ->count();
        $centerCertificatesCount = DB::table('center_certificates as certificates')
            ->join('center_enrollments as enrollments', 'enrollments.id', '=', 'certificates.center_enrollment_id')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)
            ->count();

        return response()->view('center.dashboard', compact(
            'center',
            'centerUserCount',
            'centerCourseCount',
            'centerCourses',
            'centerEnrollmentCount',
            'centerCompletedEnrollmentCount',
            'centerCertificatesCount'
        ));
    }
}
