<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ReportsController extends CenterController
{
    public function __invoke(): Response
    {
        $center = $this->center();
        $courses = DB::table('center_courses as courses')
            ->where('courses.center_id', $center->id)
            ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
            ->select('courses.*')
            ->selectRaw('COUNT(enrollments.id) as enrollment_count')
            ->selectRaw("COUNT(CASE WHEN enrollments.status = 'completed' THEN 1 END) as completed_enrollment_count")
            ->selectRaw('COALESCE(SUM(enrollments.final_grade), 0) as grade_total')
            ->groupBy('courses.id')
            ->orderByDesc('courses.created_at')
            ->get();

        $enrollmentCount = $courses->sum('enrollment_count');
        $completedEnrollmentCount = $courses->sum('completed_enrollment_count');
        $completionRate = $enrollmentCount > 0 ? round(($completedEnrollmentCount / $enrollmentCount) * 100, 1) : null;
        $revenue = DB::table('center_payments')
            ->where('center_id', $center->id)
            ->whereIn('status', ['paid', 'succeeded'])
            ->sum('amount');
        $trainingHours = $courses->sum(function ($course) {
            return $course->duration_unit === 'hour' ? (int) $course->duration * (int) $course->enrollment_count : 0;
        });
        $categoryDistribution = $courses->groupBy('category')->map(function ($categoryCourses, $category) use ($enrollmentCount) {
            $count = $categoryCourses->sum('enrollment_count');
            return (object) [
                'category' => $category ?: 'غير مصنف',
                'count' => $count,
                'percentage' => $enrollmentCount > 0 ? round(($count / $enrollmentCount) * 100, 1) : 0,
            ];
        })->sortByDesc('count')->values();
        $sidebarStudentCount = DB::table('center_students')->where('center_id', $center->id)->count();
        $sidebarCertificateCount = DB::table('center_certificates as certificates')
            ->join('center_enrollments as enrollments', 'enrollments.id', '=', 'certificates.center_enrollment_id')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)
            ->count();

        return response()->view('center.reports', compact(
            'center',
            'courses',
            'enrollmentCount',
            'completedEnrollmentCount',
            'completionRate',
            'revenue',
            'trainingHours',
            'categoryDistribution',
            'sidebarStudentCount',
            'sidebarCertificateCount'
        ));
    }
}
