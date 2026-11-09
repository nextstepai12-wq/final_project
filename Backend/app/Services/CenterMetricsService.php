<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CenterMetricsService
{
    /** الهدف: جلب أعداد عناصر السايدبار مع تخزين مؤقت قصير. */
    public function sidebarCounts(int $centerId): array
    {
        return Cache::remember("center.{$centerId}.metrics", now()->addMinutes(5), function () use ($centerId): array {
            return [
                'courses' => DB::table('center_courses')->where('center_id', $centerId)->count(),
                'students' => DB::table('center_students')->where('center_id', $centerId)->count(),
                'certificates' => DB::table('center_certificates as certificates')
                    ->join('center_enrollments as enrollments', 'enrollments.id', '=', 'certificates.center_enrollment_id')
                    ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
                    ->where('courses.center_id', $centerId)->count(),
                'reviews' => DB::table('center_reviews')->where('center_id', $centerId)->count(),
                'tickets' => DB::table('center_support_tickets')->where('center_id', $centerId)->count(),
            ];
        });
    }

    /** الهدف: جلب الإحصاءات العامة للوحة المركز مع تخزين مؤقت قصير. */
    public function dashboardStats(int $centerId): array
    {
        return Cache::remember("center:{$centerId}:dashboard-stats", now()->addMinutes(5), function () use ($centerId): array {
            $enrollments = DB::table('center_enrollments as enrollments')
                ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
                ->where('courses.center_id', $centerId);

            return [
                'courses' => DB::table('center_courses')->where('center_id', $centerId)->count(),
                'enrollments' => (clone $enrollments)->count(),
                'completed_enrollments' => (clone $enrollments)->where('enrollments.status', 'completed')->count(),
                'students' => DB::table('center_students')->where('center_id', $centerId)->count(),
            ];
        });
    }

    /** الهدف: إبطال إحصاءات مركز بعد عملية كتابة. */
    public function forget(int $centerId): void
    {
        Cache::forget("center.{$centerId}.metrics");
        Cache::forget("center:{$centerId}:sidebar-counts");
        Cache::forget("center:{$centerId}:dashboard-stats");
    }
}
