<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   public function boot(): void
    {
 Route::bind('userNotification', function ($value) {
    return UserNotification::where('id', $value)
        ->where('user_id', auth()->id())
        ->firstOrFail();
});
    }
}
