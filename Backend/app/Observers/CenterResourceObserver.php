<?php

namespace App\Observers;

use App\Models\CenterCertificate;
use App\Models\CenterCourse;
use App\Models\CenterEnrollment;
use App\Models\CenterReview;
use App\Models\CenterStudent;
use App\Models\CenterSupportTicket;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** يبطل مؤشرات المركز عند تغيير أي مورد مؤثر في الإحصاءات. */
class CenterResourceObserver
{
    public function created(object $model): void
    {
        $this->forget($model);
    }

    public function updated(object $model): void
    {
        $this->forget($model);
    }

    public function deleted(object $model): void
    {
        $this->forget($model);
    }

    private function forget(object $model): void
    {
        $centerId = $this->centerId($model);

        if ($centerId === null) {
            return;
        }

        // نبطل الكاش حتى تظهر أعداد السايدبار والإحصاءات بعد العملية مباشرة.
        Cache::forget("center.{$centerId}.metrics");
        Cache::forget("center:{$centerId}:sidebar-counts");
        Cache::forget("center:{$centerId}:dashboard-stats");
    }

    private function centerId(object $model): ?int
    {
        if ($model instanceof CenterCertificate) {
            return $model->enrollment?->course?->center_id
                ?? DB::table('center_enrollments as enrollments')
                    ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
                    ->where('enrollments.id', $model->center_enrollment_id)
                    ->value('courses.center_id');
        }

        if ($model instanceof CenterEnrollment) {
            return DB::table('center_courses')
                ->where('id', $model->center_course_id)
                ->value('center_id');
        }

        return $model->center_id ?? null;
    }
}
