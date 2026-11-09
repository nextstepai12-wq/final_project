<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CourseDashboardService
{
    /**
     * الهدف: جمع مؤشرات دورة واحدة لمركز محدد.
     * المدخلات: رقم الدورة ورقم المركز المالك.
     * المخرجات: بيانات الدورة وإحصاءات لوحة التحكم.
     * الاستثناءات: 404 إذا لم تكن الدورة موجودة أو لا تنتمي للمركز.
     */
    public function forCourse(int $courseId, int $centerId): array
    {
        $course = DB::table('center_courses')
            ->where('id', $courseId)->where('center_id', $centerId)->first();
        abort_if($course === null, 404);

        $enrollments = DB::table('center_enrollments')->where('center_course_id', $courseId);
        $studentsCount = (clone $enrollments)->count();
        $completedCount = (clone $enrollments)->where('status', 'completed')->count();
        $certificatesCount = DB::table('center_certificates')
            ->whereIn('center_enrollment_id', (clone $enrollments)->select('id'))->count();
        $revenue = DB::table('center_payments')->where('center_id', $centerId)
            ->whereIn('status', ['paid', 'succeeded'])->sum('amount');
        $avgRating = DB::table('center_reviews')->where('center_id', $centerId)
            ->where('center_course_id', $courseId)->avg('rating');

        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "TO_CHAR(created_at, 'YYYY-MM')";

        return [
            'course' => $course,
            'stats' => [
                'students_count' => $studentsCount,
                'completion_rate' => $studentsCount > 0 ? round($completedCount / $studentsCount * 100, 1) : 0,
                'avg_rating' => $avgRating !== null ? round((float) $avgRating, 2) : null,
                'revenue' => (float) $revenue,
                'attendance_rate' => null,
                'certificates_count' => $certificatesCount,
                'recent_enrollments' => (clone $enrollments)->orderByDesc('created_at')->limit(5)->get(),
                'monthly_progress' => DB::table('center_enrollments')
                    ->selectRaw("{$monthExpression} as month, COUNT(*) as total")
                    ->where('center_course_id', $courseId)
                    ->where('created_at', '>=', now()->subMonths(6))
                    ->groupByRaw($monthExpression)
                    ->orderBy('month')->get(),
            ],
        ];
    }
}
