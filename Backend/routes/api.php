<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LookupController;
use App\Http\Controllers\API\University\DeanshipController;
use App\Http\Controllers\API\University\FacultyController;
use App\Http\Controllers\API\University\MajorController;
use App\Http\Controllers\API\UniversityAdmin\NotificationController;
use App\Http\Controllers\API\UniversityAdmin\StudentController;
use App\Http\Controllers\API\UniversityAdmin\UniversityAdminLookupController;
use App\Http\Controllers\API\UniversityController;
use App\Http\Controllers\OrganizationMemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// -------------------- Auth --------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);


Route::get('/lookups/branches', [LookupController::class, 'branches']);
Route::get('/lookups/universities', [LookupController::class, 'universities']);
Route::get('/lookups/inclinations', [LookupController::class, 'inclinations']);
Route::get('/lookups/universities/{id}/majors', [LookupController::class, 'universityMajors']);


// -------------------- Authenticated Routes --------------------
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data'   => $request->user()->load('profile'),
        ]);
    });

    // ===== Organization Members =====

    // جلب أعضاء فريق الجامعة
    Route::get('/university/members', [
        OrganizationMemberController::class,
        'index',
    ]);

    // إرسال دعوة لعضو جديد
    Route::post('/university/members/invite', [
        OrganizationMemberController::class,
        'invite',
    ]);

    // التحقق من هوية المستخدم قبل تنفيذ تعديل حساس
    Route::post('/university/verify-credentials', [
        OrganizationMemberController::class,
        'verifyCredentials',
    ]);

    // باقي الـ authenticated routes هنا

    // ===== University Panel (لوحة الجامعة نفسها فقط) =====
    Route::prefix('university')->group(function () {
        Route::get('/majors', [MajorController::class, 'index']);
        Route::get('/majors/{id}', [MajorController::class, 'show']);
        Route::post('/majors', [MajorController::class, 'store']);



    Route::middleware('permission:manage-academic-content')->group(function () {
        Route::get('/deanships', [DeanshipController::class, 'index']);
        Route::post('/deanships', [DeanshipController::class, 'store']);
        Route::get('/deanships/{id}', [DeanshipController::class, 'show']);
        Route::put('/deanships/{id}', [DeanshipController::class, 'update']);
        Route::delete('/deanships/{id}', [DeanshipController::class, 'destroy']);

        Route::get('/faculties', [FacultyController::class, 'index']);
        Route::post('/faculties', [FacultyController::class, 'store']);
        Route::get('/faculties/{id}', [FacultyController::class, 'show']);
        Route::put('/faculties/{id}', [FacultyController::class, 'update']);
        Route::delete('/faculties/{id}', [FacultyController::class, 'destroy']);
    });
    });

    // ===== University Admin (الإدارة المركزية - كل الجامعات) =====
    Route::prefix('university-admin')->group(function () {
        Route::get('/students', [StudentController::class, 'index']);

        Route::prefix('lookup')->group(function () {
            Route::get('/faculties', [UniversityAdminLookupController::class, 'faculties']);
            Route::get('/deanships', [UniversityAdminLookupController::class, 'deanships']);
            Route::get('/majors', [UniversityAdminLookupController::class, 'majors']);
        });
});
// ===== Notifications =====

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

    // ===== Test Routes (مؤقتة - للتجربة فقط) =====
    Route::post('/test-ai-extraction', function (Request $request, \App\Services\StudyPlanImportService $importService) {
        $request->validate([
            'major_id'      => 'required|integer|exists:majors,id',
            'academic_year' => 'required|integer',
            'file'          => 'required|file|mimes:pdf',
        ]);

        $major = \App\Models\Major::findOrFail($request->major_id);

        $user = \App\Models\User::first();
        if (!$user) {
            $user = clone new \App\Models\User();
            $user->id = 1;
            $user->role = 'university';
            $user->university_id = $major->faculty
                ? $major->faculty->university_id
                : ($major->deanship ? $major->deanship->university_id : 1);
        }

        try {
            $studyPlan = $importService->uploadAndProcess(
                file: $request->file('file'),
                major: $major,
                uploadedBy: $user,
                academicYear: (int) $request->academic_year,
                strict: (bool) $request->boolean('strict')
            );

            return response()->json([
                'status'             => 'success',
                'study_plan_id'      => $studyPlan->id,
                'processing_status'  => $studyPlan->status,
                'processing_error'   => $studyPlan->processing_error,
                'extracted_data'     => $studyPlan->raw_extracted_data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    });

});
