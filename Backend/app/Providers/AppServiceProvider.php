<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use App\Models\UserNotification;
use App\Models\CenterCourse;
use App\Models\CenterStudent;
use App\Models\CenterCertificate;
use App\Models\CenterReview;
use App\Models\CenterSupportTicket;
use App\Models\CenterEnrollment;
use App\Observers\CenterResourceObserver;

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
    }
}
