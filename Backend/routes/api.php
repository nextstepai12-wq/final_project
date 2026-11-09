<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Authentication & Public Lookups
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LookupController;

// University API Controllers
use App\Http\Controllers\API\University\BrowseDeanshipsController;
use App\Http\Controllers\API\University\DeanshipController;
use App\Http\Controllers\API\University\FacultyController;
use App\Http\Controllers\API\University\MajorController;
use App\Http\Controllers\API\University\StudyPlanController;
use App\Http\Controllers\API\University\StudentsController;
use App\Http\Controllers\API\University\UniversityProfileController;
use App\Http\Controllers\API\University\SupportDashboardController;

// University Admin API Controllers
use App\Http\Controllers\API\UniversityAdmin\NotificationController;
use App\Http\Controllers\API\UniversityAdmin\StudentController;
use App\Http\Controllers\API\UniversityAdmin\UniversityAdminLookupController;

// Shared Controllers
use App\Http\Controllers\OrganizationMemberController;
use App\Http\Controllers\API\University\OverviewController;
use App\Http\Controllers\API\University\StatisticsController as UniversityStatisticsApiController;
use App\Http\Controllers\API\University\SettingsDashboardController as UniversitySettingsDashboardApiController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\API\Center\CourseDashboardApiController;


// ==========================================================================
// 1. Authentication - Public
// ==========================================================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');


// ==========================================================================
// 2. Lookups - Public
// ==========================================================================

Route::get('/lookups/branches', [LookupController::class, 'branches']);

Route::get('/lookups/universities', [LookupController::class, 'universities']);

Route::get('/lookups/inclinations', [LookupController::class, 'inclinations']);

Route::get(
    '/lookups/universities/{id}/majors',
    [LookupController::class, 'universityMajors']
);

Route::get('/center/courses/{courseId}/dashboard', [CourseDashboardApiController::class, 'show'])
    ->middleware('center')->name('api.center.courses.dashboard');


// ==========================================================================
// 3. Authenticated Routes
// ==========================================================================

Route::middleware('auth:sanctum')->group(function () {

    // ----------------------------------------------------------------------
    // 3.1 Authenticated User
    // ----------------------------------------------------------------------

    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data' => $request->user()->load('profile'),
        ]);
    });


    // ----------------------------------------------------------------------
    // 3.2 Notifications
    // ----------------------------------------------------------------------

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('api.notifications.index');

    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
        ->name('api.notifications.markAllRead');

    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('api.notifications.markRead');

    Route::get('/notification-preferences', [NotificationController::class, 'getPreferences'])
        ->name('api.notification-preferences.index');

    Route::put('/notification-preferences', [NotificationController::class, 'updatePreferences'])
        ->name('api.notification-preferences.update');


    // ======================================================================
    // 4. University Panel
    // ======================================================================

    Route::middleware('university')
        ->prefix('university')
        ->group(function () {


            // ------------------------------------------------------------------
            // 4.1 Organization Members
            // ------------------------------------------------------------------

Route::middleware('permission:manage-team')->group(function () {

    Route::get('/members', [OrganizationMemberController::class, 'index']);

    Route::post('/members/invite', [OrganizationMemberController::class, 'invite']);

    Route::put('/members/{id}/role', [OrganizationMemberController::class, 'updateRole']);

    Route::delete('/members/{id}', [OrganizationMemberController::class, 'destroy']);

});

// التحقق من بيانات المستخدم الحالي
Route::post('/verify-credentials', [OrganizationMemberController::class, 'verifyCredentials']);
            // ------------------------------------------------------------------
            // 4.2 University Support
            // ------------------------------------------------------------------
            // Protected by auth:sanctum + UniversityMiddleware.
            // Ticket ownership is checked inside the Controller.

            Route::prefix('support')->group(function () {

                Route::get('/', [SupportDashboardController::class, 'index']);

                Route::post('/', [SupportDashboardController::class, 'store']);

                Route::post('/draft', [SupportDashboardController::class, 'draft']);

                Route::get('/drafts', [SupportDashboardController::class, 'drafts']);

                Route::patch('/{id}/send', [SupportDashboardController::class, 'send'])
                    ->whereNumber('id');

                Route::patch('/{id}/close', [SupportDashboardController::class, 'close'])
                    ->whereNumber('id');

            });


            // ------------------------------------------------------------------
            // 4.3 University General Settings
            // ------------------------------------------------------------------
            // Requires manage-general-settings.

            Route::middleware('permission:manage-general-settings')
                ->prefix('settings-general')
                ->group(function () {

                    Route::get('/', [UniversityProfileController::class, 'index']);

                    Route::put('/', [UniversityProfileController::class, 'update']);

                    Route::post('/logo', [UniversityProfileController::class, 'updateLogo']);

                    Route::post('/cover', [UniversityProfileController::class, 'updateCover']);

                });


            // ------------------------------------------------------------------
            // 4.4 University Students
            // ------------------------------------------------------------------

            Route::get('/students', [StudentsController::class, 'index']);
      // ------------------------------------------------------------------
            // 4.4 overview Students
            // ------------------------------------------------------------------

            Route::get('/overview', [OverviewController::class, 'index']);


            Route::get('/statistics', [UniversityStatisticsApiController::class, 'index']);

            Route::get('/settings-dashboard', [UniversitySettingsDashboardApiController::class, 'index']);
            // ==================================================================
            // 4.5 Browse Deanships & Study Plans
            // ==================================================================
            // Read operations require university authentication only.
            // Update and delete require manage-academic-content.


            // Browse Deanships Page Data
            Route::get(
                '/browse-deanships',
                [BrowseDeanshipsController::class, 'index']
            );


            Route::prefix('browse')->group(function () {

                // --------------------------------------------------------------
                // Read Operations
                // --------------------------------------------------------------

                Route::get(
                    '/deanships/{deanship}/majors',
                    [BrowseDeanshipsController::class, 'majors']
                );

                Route::get(
                    '/study-plans/{studyPlan}',
                    [BrowseDeanshipsController::class, 'showStudyPlan']
                )->whereNumber('studyPlan');


                // --------------------------------------------------------------
                // Academic Content Management
                // Requires manage-academic-content
                // --------------------------------------------------------------

                Route::middleware('permission:manage-academic-content')
                    ->group(function () {

                        Route::put(
                            '/study-plans/{studyPlan}/courses/{studyPlanCourse}',
                            [BrowseDeanshipsController::class, 'updateStudyPlanCourse']
                        )
                            ->whereNumber('studyPlan')
                            ->whereNumber('studyPlanCourse');


                        Route::delete(
                            '/study-plans/{studyPlan}/courses/{studyPlanCourse}',
                            [BrowseDeanshipsController::class, 'deleteStudyPlanCourse']
                        )
                            ->whereNumber('studyPlan')
                            ->whereNumber('studyPlanCourse');

                    });

            });


            // ==================================================================
            // 4.6 Academic Content
            // ==================================================================
            // Requires manage-academic-content.
            // Faculties, Deanships, Majors and Study Plans.

            Route::middleware('permission:manage-academic-content')
                ->group(function () {


                    // ----------------------------------------------------------
                    // Deanships
                    // ----------------------------------------------------------

                    Route::get('/deanships', [DeanshipController::class, 'index']);

                    Route::post('/deanships', [DeanshipController::class, 'store']);

                    Route::get('/deanships/{id}', [DeanshipController::class, 'show']);

                    Route::put('/deanships/{id}', [DeanshipController::class, 'update']);

                    Route::delete('/deanships/{id}', [DeanshipController::class, 'destroy']);


                    // ----------------------------------------------------------
                    // Majors
                    // ----------------------------------------------------------

                    Route::get('/majors', [MajorController::class, 'index']);

                    Route::get('/majors/{id}', [MajorController::class, 'show']);

                    Route::post('/majors', [MajorController::class, 'store']);

                    Route::put('/majors/{id}', [MajorController::class, 'update']);

                    Route::delete('/majors/{id}', [MajorController::class, 'destroy']);


                    // ----------------------------------------------------------
                    // Faculties
                    // ----------------------------------------------------------

                    Route::get('/faculties', [FacultyController::class, 'index']);

                    Route::post('/faculties', [FacultyController::class, 'store']);

                    // Faculty show is not implemented yet.
                    // Route::get('/faculties/{id}', [FacultyController::class, 'show']);

                    Route::put('/faculties/{id}', [FacultyController::class, 'update']);

                    Route::delete('/faculties/{id}', [FacultyController::class, 'destroy']);







                    // ----------------------------------------------------------
                    // Study Plans
                    // ----------------------------------------------------------

                    Route::prefix('study-plans')->group(function () {

                        Route::get('/', [StudyPlanController::class, 'index']);

                        Route::post('/', [StudyPlanController::class, 'store']);

                        Route::post('/manual', [StudyPlanController::class, 'manual']);

                        Route::get('/{studyPlan}', [StudyPlanController::class, 'show']);

                        Route::post(
                            '/{studyPlan}/validate',
                            [StudyPlanController::class, 'validateData']
                        );

                        Route::post(
                            '/{studyPlan}/confirm',
                            [StudyPlanController::class, 'confirm']
                        );

                    });

                });

        });


    // ======================================================================
    // 5. University Admin - Central Administration
    // ======================================================================

    Route::middleware('admin')
        ->prefix('university-admin')
        ->group(function () {

            // Students - All Universities
            Route::get('/students', [StudentController::class, 'index']);


            // University Admin Lookups
            Route::prefix('lookup')->group(function () {

                Route::get('/faculties', [UniversityAdminLookupController::class, 'faculties']);

                Route::get('/deanships', [UniversityAdminLookupController::class, 'deanships']);

                Route::get('/majors', [UniversityAdminLookupController::class, 'majors']);

            });

        });


    // Test API route was removed.
    // /test-ai-extraction is intentionally not registered.

});
