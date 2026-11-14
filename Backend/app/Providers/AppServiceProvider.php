<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Models\Center;
use App\Models\UserNotification;
use App\Models\CenterCourse;
use App\Models\CenterStudent;
use App\Models\CenterCertificate;
use App\Models\CenterReview;
use App\Models\CenterSupportTicket;
use App\Models\CenterEnrollment;
use App\Observers\CenterResourceObserver;
use Illuminate\Support\Facades\Schema;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        CenterCourse::observe(CenterResourceObserver::class);
        CenterStudent::observe(CenterResourceObserver::class);
        CenterCertificate::observe(CenterResourceObserver::class);
        CenterReview::observe(CenterResourceObserver::class);
        CenterSupportTicket::observe(CenterResourceObserver::class);
        CenterEnrollment::observe(CenterResourceObserver::class);

        Blade::if('centerCan', function (string $permission) {
            return auth()->check()
                && auth()->user()->hasCenterPermission($permission);
        });

        Blade::if('centerRole', function (string $role) {
            return auth()->check()
                && auth()->user()->centerRole()?->value === $role;
        });

        Route::bind('userNotification', function ($value) {
            return UserNotification::where('id', $value)
                ->where('user_id', auth()->id())
                ->firstOrFail();
        });

        // بيانات السايبدر والهيدر لكل صفحات لوحة المركز
            // بيانات السايبدر والهيدر لكل صفحات لوحة المركز
        View::composer('layouts.center', function ($view) {
            $user = auth()->user();

            if (! $user || ! $user->center_id) {
                $view->with([
                    'navCenter'           => null,
                    'navCourseCount'      => 0,
                    'navStudentCount'     => 0,
                    'navCertificateCount' => 0,
                ]);
                return;
            }

            $centerId = $user->center_id;

            // نخزّن الأرقام فقط (وليس كائن Center) لمدة 5 دقائق
            $counts = \Illuminate\Support\Facades\Cache::remember(
                "center:{$centerId}:nav_counts",
                300,
                function () use ($centerId) {
                    $center = Center::find($centerId);

                    return [
                        'courses'  => $center ? $center->courses()->count() : 0,
                        'students' => $center ? $center->students()->count() : 0,
                        'certs'    => $center ? self::centerCertificateCount($center) : 0,
                    ];
                }
            );

            // Center::find ما زال استعلامًا واحدًا، لكن الأرقام الثلاثة صارت من الـ cache
            $view->with([
                'navCenter'           => Center::find($centerId),
                'navCourseCount'      => $counts['courses'],
                'navStudentCount'     => $counts['students'],
                'navCertificateCount' => $counts['certs'],
            ]);
        });

    }


    private static function centerCertificateCount(Center $center): int
{
    // بنية الجدول ثابتة، فخزّن قائمة الأعمدة لساعة كاملة
    $cols = \Illuminate\Support\Facades\Cache::remember(
        'schema:center_certificates:cols',
        3600,
        fn () => Schema::getColumnListing('center_certificates')
    );

    if (in_array('center_id', $cols, true)) {
        return CenterCertificate::where('center_id', $center->id)->count();
    }
    if (in_array('center_student_id', $cols, true)) {
        return CenterCertificate::whereIn('center_student_id', $center->students()->select('id'))->count();
    }
    if (in_array('center_course_id', $cols, true)) {
        return CenterCertificate::whereIn('center_course_id', $center->courses()->select('id'))->count();
    }

    return 0;
}
}
