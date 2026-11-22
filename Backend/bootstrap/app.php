<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CenterMiddleware;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\StudentMiddleware;
use App\Http\Middleware\UniversityMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureCenterAccess;
use App\Http\Middleware\EnsureCenterPermission;
use App\Http\Middleware\ScholarshipAdminMiddleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    $middleware->statefulApi();

    $middleware->validateCsrfTokens(except: [
        'api/*',
    ]);

    $middleware->alias([
        'admin' => AdminMiddleware::class,
        'university' => UniversityMiddleware::class,
        'permission' => EnsurePermission::class,
        'student' => StudentMiddleware::class,
        'center' => CenterMiddleware::class,
        'center.access' => EnsureCenterAccess::class,
        'center.permission' => EnsureCenterPermission::class,
  'scholarship_admin' => ScholarshipAdminMiddleware::class,
    ]);
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
