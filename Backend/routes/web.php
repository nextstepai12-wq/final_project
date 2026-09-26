<?php

use App\Http\Controllers\API\UniversityAdmin\NotificationController;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Center\CenterDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\OrganizationInvitationController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\StudentCourseController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentEnrolledCoursesController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentSettingsController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\University\AcademicContentController;
use App\Http\Controllers\University\BrowseDeanshipsController;
use App\Http\Controllers\University\DeanshipController;
use App\Http\Controllers\University\FacultyController;
use App\Http\Controllers\University\MajorController;
use App\Http\Controllers\University\ScholarshipController;
use App\Http\Controllers\ScholarshipController as PublicScholarshipController;
use App\Http\Controllers\University\Settingsdashboardcontroller;
use App\Http\Controllers\University\StatisticsController;
use App\Http\Controllers\University\StudyPlanController;
use App\Http\Controllers\University\SupportDashboardController;
use App\Http\Controllers\University\UniversitydashboardController;
use App\Http\Controllers\University\UniversityProfileController;
use App\Models\OrganizationInvitation;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
| تسجيل الدخول والتسجيل واستعادة كلمة المرور
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

<<<<<<< HEAD
Route::get('/quiz', function () { return view('pages.quiz'); })->name('pages.quiz');
Route::get('/results', function () { return view('pages.results'); })->name('pages.results');
Route::get('/study-plan', function () { return view('pages.study-plan'); })->name('pages.study-plan');
Route::get('/about', function () { return view('pages.about'); })->name('pages.about');
Route::get('/universities', [HomeController::class, 'universities'])->name('universities.index');
Route::get('/universities/{university}', [HomeController::class, 'showUniversity'])->name('universities.show');
Route::get('/majors/{major}', [HomeController::class, 'showMajor'])->name('majors.show');
Route::get('/scholarships', [PublicScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [PublicScholarshipController::class, 'show'])->name('scholarships.show');
=======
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
| المستخدم المسجل دخول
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
|--------------------------------------------------------------------------
| Quiz / Survey - عامة لأي مستخدم مسجل دخول (بدون دور طالب محدد)
|--------------------------------------------------------------------------
| ملاحظة: هذي مو راوتات خاصة بالطالب (مافيها views من مجلد student)، فهي
| باقية هون مستقلة. راوتات الطالب الفعلية (profile / settings / favorites /
| study-plan...) موجودة حصراً جوا مجموعة 'student' تحت.
|--------------------------------------------------------------------------
*/
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0

Route::middleware('auth')->group(function () {
    Route::get('/quiz/questions', [SurveyController::class, 'getQuestions']);
    Route::post('/quiz/responses', [SurveyController::class, 'submitResponses']);
    Route::post('/quiz/generate-recommendations', [RecommendationController::class, 'generate']);
    Route::get('/results/data', [RecommendationController::class, 'show']);
<<<<<<< HEAD
    Route::get('/profile', [StudentProfileController::class, 'show'])->name('student.profile');
    Route::get('/pages/profile', [StudentProfileController::class, 'show'])->name('pages.profile');
    Route::get('/settings', [StudentSettingsController::class, 'edit'])->name('pages.settings');
    Route::put('/settings', [StudentSettingsController::class, 'update'])->name('student.settings.update');
    Route::put('/settings/password', [StudentSettingsController::class, 'updatePassword'])->name('student.settings.password');
    Route::get('/favorites', function () { return view('pages.favorites'); })->name('pages.favorites');
    Route::get('/student/study-plan/enrolled', [StudentEnrolledCoursesController::class, 'index'])->name('student.study-plan.enrolled');
    
    // إدارة المهارات والاهتمامات
    Route::get('/skills/search', [StudentProfileController::class, 'searchSkills'])->name('student.skills.search');
    Route::post('/skills/attach', [StudentProfileController::class, 'attachSkill'])->name('student.skills.attach');
    Route::post('/skills/detach', [StudentProfileController::class, 'detachSkill'])->name('student.skills.detach');
=======
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
});


/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
| كل صفحات الطالب لازم تمر من هون: middleware ('auth','student') + prefix
| 'student', وكل الـ views لازم تكون من مجلد resources/views/student
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'student'])->prefix('student')->group(function () {
<<<<<<< HEAD
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/recommendations', [StudentDashboardController::class, 'recommendations'])->name('student.recommendations');
    Route::get('/study-plan', [StudentDashboardController::class, 'studyPlan'])->name('student.study-plan-view');
    Route::get('/enrolled-courses', [StudentDashboardController::class, 'enrolledCourses'])->name('student.enrolled-courses');
    Route::get('/study-plan/{studyPlan}/download-pdf', [StudentDashboardController::class, 'downloadPdf'])->name('student.study-plan.download-pdf');
    
=======

    Route::get('/dashboard', [StudentDashboardController::class, 'index'])
        ->name('student.dashboard');

    Route::get('/university-dashboard', function () {
        return view('student.university-dashboard');
    })->name('student.university.dashboard');

    Route::get('/questionnaire', function () {
        return view('student.quiz');
    })->name('student.questionnaire');

    Route::get('/profile', [StudentProfileController::class, 'show'])
        ->name('student.profile');

    Route::get('/settings', [StudentSettingsController::class, 'edit'])
        ->name('student.settings');
    Route::put('/settings', [StudentSettingsController::class, 'update'])
        ->name('student.settings.update');
    Route::put('/settings/password', [StudentSettingsController::class, 'updatePassword'])
        ->name('student.settings.password');

    Route::get('/favorites', function () {
        return view('student.favorites');
    })->name('student.favorites');

    Route::get('/study-plan', [StudentDashboardController::class, 'studyPlan'])
        ->name('student.study-plan-view');
    Route::get('/study-plan/enrolled', [StudentEnrolledCoursesController::class, 'index'])
        ->name('student.study-plan.enrolled');
    Route::get('/study-plan/{studyPlan}/download-pdf', [StudentDashboardController::class, 'downloadPdf'])
        ->name('student.study-plan.download-pdf');

    Route::get('/enrolled-courses', [StudentDashboardController::class, 'enrolledCourses'])
        ->name('student.enrolled-courses');

>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
    // API لحفظ وإزالة المواد
    Route::post('/courses/enroll', [StudentCourseController::class, 'enroll'])
        ->name('student.courses.enroll');
    Route::post('/courses/unenroll', [StudentCourseController::class, 'unenroll'])
        ->name('student.courses.unenroll');
});


/*
|--------------------------------------------------------------------------
| Results / Public quiz page
|--------------------------------------------------------------------------
*/

Route::get('/results', function () {
    return view('pages.results');
})->name('pages.results');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });


/*
|--------------------------------------------------------------------------
| University Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'university'])
    ->prefix('university')
    ->group(function () {

        Route::get('/', [UniversitydashboardController::class, 'dashboard'])
            ->name('university.dashboard');

        Route::get('/overview', [UniversitydashboardController::class, 'overview'])
            ->name('university.overview');

        Route::get('/students', [UniversitydashboardController::class, 'students'])
            ->name('university.students');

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

        Route::get('/majors', [MajorController::class, 'Majors'])
            ->name('university.majors');

        Route::get('/majors/create', [MajorController::class, 'create'])
            ->name('university.majors.create');

        Route::get('/majors/{major}/edit', [MajorController::class, 'edit'])
            ->name('university.majors.edit');

        Route::post('/majors', [MajorController::class, 'store'])
            ->name('university.majors.store');

        Route::put('/majors/{major}', [MajorController::class, 'update'])
            ->name('university.majors.update');

        Route::delete('/majors/{major}', [MajorController::class, 'destroy'])
            ->name('university.majors.destroy');

        /*
        |--------------------------------------------------------------------------
        | Scholarships - المنح
        |--------------------------------------------------------------------------
        */

        Route::get('/scholarships', [ScholarshipController::class, 'Scholarships'])
            ->name('university.scholarships');

        Route::get('/scholarships/create', [ScholarshipController::class, 'create'])
            ->name('university.scholarships.create');

        Route::post('/scholarships', [ScholarshipController::class, 'store'])
            ->name('university.scholarships.store');

        Route::get('/scholarships/{scholarship}/edit', [ScholarshipController::class, 'edit'])
            ->name('university.scholarships.edit');

        Route::put('/scholarships/{scholarship}', [ScholarshipController::class, 'update'])
            ->name('university.scholarships.update');

        Route::delete('/scholarships/{scholarship}', [ScholarshipController::class, 'destroy'])
            ->name('university.scholarships.destroy');

        /*
        |--------------------------------------------------------------------------
        | Browse Deanships
        |--------------------------------------------------------------------------
        */

        Route::get('/browse-deanships', [BrowseDeanshipsController::class, 'index'])
            ->name('university.browse-deanships');

        Route::get('/browse/deanships/{deanship}/majors', [BrowseDeanshipsController::class, 'majors'])
            ->name('university.browse.majors');

        /*
        |--------------------------------------------------------------------------
        | Academic Content
        |--------------------------------------------------------------------------
        */

        Route::get('/academic-content', [AcademicContentController::class, 'index'])
            ->name('university.academic-content');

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
            ->name('university.settings-general');

        Route::put('/settings-general', [UniversityProfileController::class, 'update'])
            ->name('university.settings-general.update');

        Route::post('/settings-general/logo', [UniversityProfileController::class, 'updateLogo'])
            ->name('university.settings-general.logo');

        Route::post('/settings-general/cover', [UniversityProfileController::class, 'updateCover'])
            ->name('university.settings-general.cover');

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
                    ->name('create');

                Route::post('/', [FacultyController::class, 'store'])
                    ->name('store');

                Route::get('/{faculty}/edit', [FacultyController::class, 'edit'])
                    ->name('edit');

                Route::put('/{faculty}', [FacultyController::class, 'update'])
                    ->name('update');

                Route::delete('/{faculty}', [FacultyController::class, 'destroy'])
                    ->name('destroy');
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
                    ->name('create');

                Route::post('/', [DeanshipController::class, 'store'])
                    ->name('store');

                Route::get('/{deanship}/edit', [DeanshipController::class, 'edit'])
                    ->name('edit');

                Route::put('/{deanship}', [DeanshipController::class, 'update'])
                    ->name('update');

                Route::delete('/{deanship}', [DeanshipController::class, 'destroy'])
                    ->name('destroy');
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
| Scholarships - عامة (بدون auth)
|--------------------------------------------------------------------------
*/

Route::get('/scholarships', [PublicScholarshipController::class, 'index'])
    ->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [PublicScholarshipController::class, 'show'])
    ->name('scholarships.show');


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
