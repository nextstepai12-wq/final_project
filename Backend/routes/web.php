<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminStudentManagementController;
use App\Http\Controllers\Admin\AdminUniversitiesManagementController;
use App\Http\Controllers\API\UniversityAdmin\NotificationController;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Center\CenterDashboardController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\OrganizationInvitationController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\StudentChatbotController;
use App\Http\Controllers\StudentCourseController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentEnrolledCoursesController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentProfileDataController as PD;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\StudentSettingsController;
use App\Http\Controllers\StudyPlanDataController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\University\AcademicContentController;
use App\Http\Controllers\University\BrowseDeanshipsController;
use App\Http\Controllers\University\DeanshipController;
use App\Http\Controllers\University\FacultyController;
use App\Http\Controllers\University\MajorController;
use App\Http\Controllers\University\OverviewController;
use App\Http\Controllers\University\Settingsdashboardcontroller;
use App\Http\Controllers\University\StatisticsController;
use App\Http\Controllers\University\StudentsController;
use App\Http\Controllers\University\StudyPlanController;
use App\Http\Controllers\University\SupportDashboardController;
use App\Http\Controllers\University\UniversityProfileController;
use App\Http\Controllers\UserNotificationController;
use App\Models\OrganizationInvitation;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية
|--------------------------------------------------------------------------
*/
Route::view('/jobs', 'jobs.index')->name('jobs.index');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');




    Route::view('/about', 'about')->name('about');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/terms', 'terms')->name('terms');
Route::view('/faq', 'faq')->name('faq');
/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
| تسجيل الدخول والتسجيل واستعادة كلمة المرور
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // صفحة تسجيل الدخول
    Route::get('/login', [WebAuthController::class, 'showLogin'])
        ->name('login');

    // تنفيذ تسجيل الدخول
    Route::post('/login', [WebAuthController::class, 'login'])
        ->name('login.submit');


    // صفحة إنشاء حساب طالب
    Route::get('/signup', [WebAuthController::class, 'showRegister'])
        ->name('signup');

    // تنفيذ إنشاء حساب الطالب
    Route::post('/signup', [WebAuthController::class, 'register'])
        ->name('signup.submit');


    // نسيت كلمة المرور
    Route::get('/forgot-password', [WebAuthController::class, 'showForgotPassword'])
        ->name('forgot-password');



    Route::post('/forgot-password', [WebAuthController::class, 'sendResetLink'])
        ->name('forgot-password.send');


});



/*
|--------------------------------------------------------------------------
| الصفحات العامة
|--------------------------------------------------------------------------
| صفحات يستطيع الزائر الوصول إليها بدون تسجيل دخول
|--------------------------------------------------------------------------
*/

// الجامعات
Route::get('/universities', [HomeController::class, 'universities'])
    ->name('universities.index');

// تفاصيل جامعة
Route::get('/universities/{university}', [HomeController::class, 'showUniversity'])

    ->name('universities.show');
/** */
// Coming Soon
Route::get('/coming-soon', function () {
    return view('university.coming-soon');
})->name('coming-soon');

/*
|--------------------------------------------------------------------------
| المستخدم المسجل دخولط
|--------------------------------------------------------------------------
| Routes مشتركة بين أنواع الحسابات المختلفة
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [WebAuthController::class, 'logout'])
        ->name('logout');

    Route::get('/change-password', [WebAuthController::class, 'showChangePassword'])
        ->name('change-password.show');

    Route::post('/change-password', [WebAuthController::class, 'changePassword'])
        ->name('change-password.submit');

});
                Route::get('/verify-reset-code', function () {
    return view('auth.verify-reset-code');
})->name('verify-reset-code');

Route::get('/reset-password', function () {
    return view('auth.reset-password');
})->name('reset-password');


/*
| Student Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'student'])
    ->post('/quiz/generate-recommendations', [RecommendationController::class, 'generate'])
    ->name('student.quiz.generate-recommendations');

Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->group(function () {

Route::get('/notifications', [UserNotificationController::class, 'index'])
    ->name('student.notifications');

    Route::post(
    '/confirm-registration',
    [StudentRegistrationController::class, 'confirm']
)->name('student.registration.confirm');


      //  Route::get('/dashboard', [StudentDashboardController::class, 'index'])
      //      ->name('student.dashboard');


        Route::get('/university-dashboard', function () {
            return view('student.university-dashboard');
        })->name('student.university.dashboard');

        Route::get('/questionnaire', function () {
            return view('student.quiz');
        })->name('student.quiz');

Route::get('/profile', [StudentProfileController::class, 'show'])
    ->name('student.profile');

///PROFILE
    Route::prefix('profile-data')->group(function () {
        Route::post('/experiences',        [PD::class, 'storeExperience'])->name('student.pd.experiences.store');
        Route::put('/experiences/{id}',    [PD::class, 'updateExperience'])->whereNumber('id')->name('student.pd.experiences.update');
        Route::delete('/experiences/{id}', [PD::class, 'destroyExperience'])->whereNumber('id')->name('student.pd.experiences.destroy');

        Route::post('/projects',           [PD::class, 'storeProject'])->name('student.pd.projects.store');
        Route::delete('/projects/{id}',    [PD::class, 'destroyProject'])->whereNumber('id')->name('student.pd.projects.destroy');

        Route::post('/languages',          [PD::class, 'storeLanguage'])->name('student.pd.languages.store');
        Route::delete('/languages/{id}',   [PD::class, 'destroyLanguage'])->whereNumber('id')->name('student.pd.languages.destroy');

        Route::put('/work-preferences',    [PD::class, 'updateWork'])->name('student.pd.work.update');

        Route::post('/locations',          [PD::class, 'storeLocation'])->name('student.pd.locations.store');
        Route::delete('/locations/{id}',   [PD::class, 'destroyLocation'])->whereNumber('id')->name('student.pd.locations.destroy');

        Route::post('/career-goals',        [PD::class, 'storeCareerGoal'])->name('student.pd.goals.store');
        Route::delete('/career-goals/{id}', [PD::class, 'destroyCareerGoal'])->whereNumber('id')->name('student.pd.goals.destroy');

        Route::put('/scholarship-goals',   [PD::class, 'updateScholarship'])->name('student.pd.scholarship.update');
    });





    // الاسئلة
    Route::get('/quiz/questions', [SurveyController::class, 'getQuestions'])
    ->name('student.quiz.questions');


    //نتيجة
    Route::post('/quiz/responses', [SurveyController::class, 'submitResponses'])
    ->name('student.quiz.responses');



///////////////////////////////////////////////////////////////////


Route::get('/settings', [StudentSettingsController::class, 'edit'])
    ->name('student.settings');

Route::put('/settings', [StudentSettingsController::class, 'update'])
    ->name('student.settings.update');

Route::put('/settings/password', [StudentSettingsController::class, 'updatePassword'])
    ->name('student.settings.password');


   Route::get('/student/favorites', [FavoritesController::class, 'index'])->name('student.favorites');
    Route::post('/favorites/{type}/{id}', [FavoritesController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{type}/{id}', [FavoritesController::class, 'destroy'])->name('favorites.destroy');

Route::get('/student/study-plan-data/{major}', [StudyPlanDataController::class, 'show'])
    ->name('student.study-plan-data');


        Route::get('/favorites', function () {
            return view('student.favorites');
        })->name('student.favorites');

 Route::get('/recommendations', [StudentDashboardController::class, 'recommendations'])->name('student.recommendations');
        //  نتيجة الاستبيان
Route::get('/results/data', [RecommendationController::class, 'show'])
    ->name('student.results.data');

/// عرض التيحة
Route::get('/results', function () {
    $universities = \App\Models\University::query()->orderBy('name')->get(['id', 'name']);

    $majors = \App\Models\Major::query()
        ->with(['deanship:id,university_id', 'faculty:id,university_id'])
        ->orderBy('title')
        ->get(['id', 'title', 'deanship_id', 'faculty_id'])
        ->map(fn ($m) => [
            'id'            => $m->id,
            'title'         => $m->title,
            'university_id' => $m->faculty?->university_id ?? $m->deanship?->university_id,
        ])
        ->values();

    return view('student.results', compact('universities', 'majors'));
})->name('student.results');



/// شات بوت

Route::get('/chatbot', function () {
    return view('student.chatbot');
})->name('student.chatbot');



Route::post('/chatbot/message', [StudentChatbotController::class, 'send'])
    ->name('student.chatbot.send');




    Route::post('/universities/{university}/favorite', [FavoritesController::class, 'toggle'])
        ->name('universities.favorite');

    Route::get('/favorites', [FavoritesController::class, 'index'])
        ->name('favorites.index');


 /*
        |--------------------------------------------------------------------------
        | Scholarships - المنح
        |--------------------------------------------------------------------------
        */

Route::get('/scholarships', [ScholarshipController::class, 'index'])
    ->name('student.scholarships');

Route::get('/scholarships/{scholarship}', [ScholarshipController::class, 'show'])
    ->name('student.scholarships.show');
Route::post('/favorites/{type}/{id}/toggle', [FavoritesController::class, 'toggleItem'])
    ->name('student.favorites.toggle-item');
 Route::get('/study-plan', [StudentDashboardController::class, 'studyPlan'])->name('student.study-plan-view');
    Route::get('/enrolled-courses', [StudentDashboardController::class, 'enrolledCourses'])->name('student.enrolled-courses');
    Route::get('/study-plan/{studyPlan}/download-pdf', [StudentDashboardController::class, 'downloadPdf'])->name('student.study-plan.download-pdf');



       // API لحفظ وإزالة المواد
   // API لحفظ وإزالة المواد
    Route::post('/courses/enroll', [StudentCourseController::class, 'enroll'])->name('student.courses.enroll');
    Route::post('/courses/unenroll', [StudentCourseController::class, 'unenroll'])->name('student.courses.unenroll');

    // المساقات المسجلةR
    Route::get('/enrolled-courses', [StudentEnrolledCoursesController::class, 'index'])->name('student.enrolled-courses');
  Route::post('/courses/complete', [StudentEnrolledCoursesController::class, 'complete'])->name('student.courses.complete');







  });






// تاكيد  تسجيل الطالب كطالب جامعي






///// نهاية الطالب









/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.admin-dashboard');

    Route::get('/students', [AdminStudentManagementController::class, 'index'])
        ->name('admin.admin-student-management');

    Route::post('/students', [AdminStudentManagementController::class, 'store'])
        ->name('admin.admin-student-management.store');
    Route::post('/students/bulk-delete', [AdminStudentManagementController::class, 'bulkDestroy'])
        ->name('admin.admin-student-management.bulk-delete');
    Route::post('/students/bulk-password-change', [AdminStudentManagementController::class, 'bulkPasswordChange'])
        ->name('admin.admin-student-management.bulk-password-change');
    Route::post('/students/message', [AdminStudentManagementController::class, 'message'])
        ->name('admin.admin-student-management.message');
    Route::get('/students/export', [AdminStudentManagementController::class, 'export'])
        ->name('admin.admin-student-management.export');
    Route::get('/students/{student}', [AdminStudentManagementController::class, 'show'])
        ->whereNumber('student')
        ->name('admin.admin-student-management.show');
    Route::put('/students/{student}', [AdminStudentManagementController::class, 'update'])
        ->whereNumber('student')
        ->name('admin.admin-student-management.update');
    Route::delete('/students/{student}', [AdminStudentManagementController::class, 'destroy'])
        ->whereNumber('student')
        ->name('admin.admin-student-management.destroy');


//Route::get('/universities', [AdminUniversitiesManagementController::class, 'index'])
 //   ->name('admin.admin-universities-management');




 Route::get('/universities', [AdminUniversitiesManagementController::class, 'index'])
    ->name('admin.admin-universities-management');

Route::prefix('universities')->name('admin.universities.')->group(function () {
    Route::get('/data', [AdminUniversitiesManagementController::class, 'data'])
        ->name('data');

    Route::get('/export', [AdminUniversitiesManagementController::class, 'export'])
        ->name('export');

    Route::post('/status', [AdminUniversitiesManagementController::class, 'bulkUpdateStatus'])
        ->name('status');

    Route::post('/', [AdminUniversitiesManagementController::class, 'store'])
        ->name('store');

    Route::put('/{university}', [AdminUniversitiesManagementController::class, 'update'])
        ->whereNumber('university')
        ->name('update');

    Route::delete('/{university}', [AdminUniversitiesManagementController::class, 'destroy'])
        ->whereNumber('university')
        ->name('destroy');
});

    Route::view('/question-management', 'admin.admin-question-management')
        ->name('admin.admin-question-management');

    Route::view('/scholarships', 'admin.admin-scholarships')
        ->name('admin.admin-scholarships');

    Route::view('/jobs', 'admin.admin-jobs')
        ->name('admin.admin-jobs');

    Route::view('/centers', 'admin.admin-centers')
        ->name('admin.admin-centers');

    Route::view('/ai-assistant', 'admin.admin-ai-assistant')
        ->name('admin.admin-ai-assistant');

    Route::view('/settings', 'admin.admin-settings-general')
        ->name('admin.admin-settings-general');



    });


/*
|--------------------------------------------------------------------------
| University Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'university'])
    ->prefix('university')
    ->group(function () {


        // الرئيسية → نظرة عامة
        Route::get('/', fn () => redirect()->route('university.overview'))
            ->name('university.dashboard');

        Route::get('/overview', OverviewController::class)
            ->name('university.overview');

        // الطلاب (مؤقتاً على الكنترولر القديم لحد ما ننقلها لـ StudentsController)
   Route::get('/students', StudentsController::class)->name('university.students');
        // الدعم
        Route::get('/support', [SupportDashboardController::class, 'index'])
            ->name('university.support');
        Route::post('/support', [SupportDashboardController::class, 'store'])
            ->name('university.support.store');
        Route::post('/support/draft', [SupportDashboardController::class, 'draft'])
            ->name('university.support.draft');
        Route::get('/support/drafts', [SupportDashboardController::class, 'drafts'])
            ->name('university.support.drafts');
        Route::patch('/support/{id}/send', [SupportDashboardController::class, 'send'])
            ->name('university.support.send');
        Route::patch('/support/{id}/close', [SupportDashboardController::class, 'close'])
            ->name('university.support.close');

        // صلاحيات الأعضاء
        Route::get('/member-permissions', function () {
            return view('university.university-member-permissions');
        })->name('university.member-permissions')
          ->middleware('permission:manage-team');


        /*
        |--------------------------------------------------------------------------
        | الإشعارات - Notifications
        |--------------------------------------------------------------------------
        */

        // صفحة الإشعارات نفسها (Blade)
        Route::get('/notifications', [NotificationPageController::class, 'show'])
            ->name('university.notifications');

        // بيانات الإشعارات (JSON) — مسار مختلف عن صفحة العرض حتى ما يصير تعارض
        Route::get('/notifications/data', [NotificationController::class, 'index'])
            ->name('university.notifications.data');

        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
            ->name('university.notifications.mark-all-read');

        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
            ->name('university.notifications.read');

        Route::get('/notification-preferences', [NotificationController::class, 'getPreferences'])
            ->name('university.notification-preferences.show');

        Route::put('/notification-preferences', [NotificationController::class, 'updatePreferences'])
            ->name('university.notification-preferences.update');

        /*
        |--------------------------------------------------------------------------
        | Majors - التخصصات
        |--------------------------------------------------------------------------
        */
        // التخصصات
        Route::get('/majors', [MajorController::class, 'index'])
            ->name('university.majors');
        Route::get('/majors/create', [MajorController::class, 'create'])
            ->name('university.majors.create');
        Route::post('/majors', [MajorController::class, 'store'])
            ->name('university.majors.store');
        Route::get('/majors/{major}/edit', [MajorController::class, 'edit'])
            ->name('university.majors.edit');
        Route::put('/majors/{major}', [MajorController::class, 'update'])
            ->name('university.majors.update');
        Route::delete('/majors/{major}', [MajorController::class, 'destroy'])
            ->name('university.majors.destroy');


        /*
        |--------------------------------------------------------------------------
        | Browse Deanships
        |--------------------------------------------------------------------------
        */

        Route::get('/browse-deanships', [BrowseDeanshipsController::class, 'index'])
            ->name('university.browse-deanships');

        Route::get('/browse/deanships/{deanship}/majors', [BrowseDeanshipsController::class, 'majors'])
            ->name('university.browse.majors');

        Route::get('/browse/study-plans/{studyPlan}', [BrowseDeanshipsController::class, 'showStudyPlan'])
            ->name('university.browse.study-plans.show');

        Route::put('/browse/study-plans/{studyPlan}/courses/{studyPlanCourse}', [BrowseDeanshipsController::class, 'updateStudyPlanCourse'])
            ->name('university.browse.study-plans.courses.update');

        Route::delete('/browse/study-plans/{studyPlan}/courses/{studyPlanCourse}', [BrowseDeanshipsController::class, 'deleteStudyPlanCourse'])
            ->name('university.browse.study-plans.courses.destroy');

        /*
        |--------------------------------------------------------------------------
        | Academic Content
        |--------------------------------------------------------------------------
        */

        Route::get('/academic-content', [AcademicContentController::class, 'index'])
            ->name('university.academic-content')
            ->middleware('permission:manage-academic-content');

        /*
        |--------------------------------------------------------------------------
        | University Settings
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [Settingsdashboardcontroller::class, 'index'])
            ->name('university.settings');

        /*
        |--------------------------------------------------------------------------
        | General Settings / University Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/settings-general', [UniversityProfileController::class, 'index'])
            ->name('university.settings-general')
            ->middleware('permission:manage-general-settings');

        Route::put('/settings-general', [UniversityProfileController::class, 'update'])
            ->name('university.settings-general.update')
            ->middleware('permission:manage-general-settings');

        Route::post('/settings-general/logo', [UniversityProfileController::class, 'updateLogo'])
            ->name('university.settings-general.logo')
            ->middleware('permission:manage-general-settings');

        Route::post('/settings-general/cover', [UniversityProfileController::class, 'updateCover'])
            ->name('university.settings-general.cover')
            ->middleware('permission:manage-general-settings');

        /*
        |--------------------------------------------------------------------------
        | Statistics - الإحصائيات
        |--------------------------------------------------------------------------
        */

        Route::get('/statistics', [StatisticsController::class, 'index'])
            ->name('university.statistics');

        /*
        |--------------------------------------------------------------------------
        | Faculties - الكليات
        |--------------------------------------------------------------------------
        */

        Route::prefix('faculties')
            ->name('university.faculties.')
            ->group(function () {

                Route::get('/create', [FacultyController::class, 'create'])
                    ->name('create')
                    ->middleware('permission:manage-academic-content');

                Route::post('/', [FacultyController::class, 'store'])
                    ->name('store')
                    ->middleware('permission:manage-academic-content');

                Route::get('/{faculty}/edit', [FacultyController::class, 'edit'])
                    ->name('edit')
                    ->middleware('permission:manage-academic-content');

                Route::put('/{faculty}', [FacultyController::class, 'update'])
                    ->name('update')
                    ->middleware('permission:manage-academic-content');

                Route::delete('/{faculty}', [FacultyController::class, 'destroy'])
                    ->name('destroy')
                    ->middleware('permission:manage-academic-content');
            });

        /*
        |--------------------------------------------------------------------------
        | Deanships - العمادات
        |--------------------------------------------------------------------------
        */

        Route::prefix('deanships')
            ->name('university.deanships.')
            ->group(function () {

                Route::get('/create', [DeanshipController::class, 'create'])
                    ->name('create')
                    ->middleware('permission:manage-academic-content');

                Route::post('/', [DeanshipController::class, 'store'])
                    ->name('store')
                    ->middleware('permission:manage-academic-content');

                Route::get('/{deanship}/edit', [DeanshipController::class, 'edit'])
                    ->name('edit')
                    ->middleware('permission:manage-academic-content');

                Route::put('/{deanship}', [DeanshipController::class, 'update'])
                    ->name('update')
                    ->middleware('permission:manage-academic-content');

                Route::delete('/{deanship}', [DeanshipController::class, 'destroy'])
                    ->name('destroy')
                    ->middleware('permission:manage-academic-content');
            });

        /*
        |--------------------------------------------------------------------------
        | Study Plans - الخطط الدراسية
        |--------------------------------------------------------------------------
        */

        Route::prefix('study-plans')
            ->name('university.study-plans.')
            ->group(function () {

                Route::get('/', [StudyPlanController::class, 'index'])
                    ->name('index');

                Route::get('/create', [StudyPlanController::class, 'create'])
                    ->name('create');

                Route::post('/', [StudyPlanController::class, 'store'])
                    ->name('store');

                Route::post('/preview', [StudyPlanController::class, 'preview'])
                    ->name('preview');

                Route::post('/manual', [StudyPlanController::class, 'manual'])
                    ->name('manual');

                Route::get('/{studyPlan}/review', [StudyPlanController::class, 'review'])
                    ->name('review');

                Route::post('/{studyPlan}/validate', [StudyPlanController::class, 'validateData'])
                    ->name('validate');

                Route::post('/{studyPlan}/confirm', [StudyPlanController::class, 'confirm'])
                    ->name('confirm');

                Route::post('/{studyPlan}/confirm-json', [StudyPlanController::class, 'confirmJson'])
                    ->name('confirm-json');

                Route::get('/{studyPlan}/show-json', [StudyPlanController::class, 'showJson'])
                    ->name('show-json');
            });
    });


/*
|--------------------------------------------------------------------------
| Center Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'center'])
    ->prefix('center')
    ->group(function () {

        Route::get('/', [CenterDashboardController::class, 'dashboard'])
            ->name('center.dashboard');
    });


/*
|--------------------------------------------------------------------------
|  الدعوة للاعضاء
|--------------------------------------------------------------------------
*/

Route::prefix('organization/invitation/{token}')->name('organization.invitation.')->group(function () {
    Route::get('/', [OrganizationInvitationController::class, 'show'])->name('show');
    Route::post('/accept', [OrganizationInvitationController::class, 'accept'])->name('accept');
    Route::get('/waiting', [OrganizationInvitationController::class, 'waiting'])->name('waiting');
    Route::post('/send-code', [OrganizationInvitationController::class, 'sendCode'])->name('send-code');
    Route::get('/code', [OrganizationInvitationController::class, 'showVerifyCode'])->name('code.show');
    Route::post('/code', [OrganizationInvitationController::class, 'verifyCode'])->name('code.verify');
    Route::get('/password', [OrganizationInvitationController::class, 'showSetPassword'])->name('password.show');
    Route::post('/password', [OrganizationInvitationController::class, 'setPassword'])->name('password.set');
});




Route::get('/majors/{major}', [HomeController::class, 'showMajor'])
    ->name('majors.show');
/// للتجربة
Route::get('/preview-invitation-password', function () {

    $invitation = new OrganizationInvitation([
        'name' => 'أحمد محمد',
        'email' => 'ahmed@example.com',
    ]);

    $token = 'preview-token';

    return view('organization.invitation-set-password', [
        'invitation' => $invitation,
        'token' => $token,
    ]);

})->name('preview.invitation.password');















/// الاشعارات العام ة
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [UserNotificationController::class, 'index'])->name('index');
    Route::get('/latest', [UserNotificationController::class, 'latest'])->name('latest');
    Route::post('/read-all', [UserNotificationController::class, 'readAll'])->name('readAll');
    Route::delete('/clear-read', [UserNotificationController::class, 'clearRead'])->name('clearRead');
    Route::get('/{userNotification}/read', [UserNotificationController::class, 'read'])->name('read');
    Route::post('/{userNotification}/mark-read', [UserNotificationController::class, 'markRead'])->name('markRead');
    Route::delete('/{userNotification}', [UserNotificationController::class, 'destroy'])->name('destroy');
});


