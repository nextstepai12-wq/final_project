<?php

use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminCentersController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminStudentManagementController;
use App\Http\Controllers\Admin\AdminUniversitiesManagementController;
use App\Http\Controllers\API\UniversityAdmin\NotificationController;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Center\BillingController as CenterBillingController;
use App\Http\Controllers\Center\CertificatesController as CenterCertificatesController;
use App\Http\Controllers\Center\CourseFormController as CenterCourseFormController;
use App\Http\Controllers\Center\CoursesArchiveController as CenterCoursesArchiveController;
use App\Http\Controllers\Center\CoursesController as CenterCoursesController;
use App\Http\Controllers\Center\DashboardController as CenterDashboardController;
use App\Http\Controllers\Center\DiscountsController as CenterDiscountsController;
use App\Http\Controllers\Center\ProfileController as CenterProfileController;
use App\Http\Controllers\Center\ProfileEditController as CenterProfileEditController;
use App\Http\Controllers\Center\PromotionsController as CenterPromotionsController;
use App\Http\Controllers\Center\QualificationController as CenterQualificationController;
use App\Http\Controllers\Center\ReportsController as CenterReportsController;
use App\Http\Controllers\Center\ReviewsController as CenterReviewsController;
use App\Http\Controllers\Center\SettingsController as CenterSettingsController;
use App\Http\Controllers\Center\StudentsController as CenterStudentsController;
use App\Http\Controllers\Center\SubscriptionsController as CenterSubscriptionsController;
use App\Http\Controllers\Center\SupportController as CenterSupportController;
use App\Http\Controllers\Center\WorkshopsController as CenterWorkshopsController;
use App\Http\Controllers\CenterGeneralController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationPageController;
use App\Http\Controllers\OrganizationInvitationController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicJobController;
use App\Http\Controllers\PublicWorkshopController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\StudentArticleController;
use App\Http\Controllers\StudentChatbotController;
use App\Http\Controllers\StudentCourseController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentEnrolledCoursesController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentProfileDataController as PD;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\StudentSettingsController;
use App\Http\Controllers\StudentTrainingController;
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
use App\Http\Controllers\Admin\AdminScholarshipsController;

/*
|--------------------------------------------------------------------------
| الصفحة الرئيسية
|--------------------------------------------------------------------------
*/
Route::get('/jobs', [PublicJobController::class, 'index'])->name('jobs.index');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| المراكز العامة (General Centers)
|--------------------------------------------------------------------------
| /general-centers                                   قائمة المراكز
| /general-centers/{center}                          تفاصيل المركز
| /general-centers/{center}/courses/{course}         صفحة الدورة (تسجيل دخول)
| /general-centers/{center}/courses/{course}/register فورم التسجيل (تسجيل دخول)
|--------------------------------------------------------------------------
*/
Route::prefix('general-centers')->name('centers.general.')->group(function () {
    Route::get('/', [CenterGeneralController::class, 'index'])->name('index');
    Route::get('/{center}', [CenterGeneralController::class, 'details'])->name('details');

    Route::post('/{center}/enroll', [CenterGeneralController::class, 'enroll'])
        ->middleware('throttle:6,1')->name('enroll');

    Route::middleware('auth')->group(function () {
        Route::get('/{center}/courses/{course}', [CenterGeneralController::class, 'course'])->name('course');

        // فورم التسجيل اللي عمله المركز
        Route::get('/{center}/courses/{course}/register', [CenterGeneralController::class, 'registerForm'])->name('course.register');
        Route::post('/{center}/courses/{course}/register', [CenterGeneralController::class, 'submitForm'])
            ->middleware('throttle:10,1')->name('course.register.submit');

        // تقييم الدورة (للمسجلين فقط)
        Route::post('/{center}/courses/{course}/reviews', [CenterGeneralController::class, 'storeReview'])
            ->middleware('throttle:10,1')->name('course.review');

        // تسجيل مباشر (إذا ما في فورم)
        Route::post('/{center}/courses/{course}/enroll', [CenterGeneralController::class, 'enrollCourse'])
            ->middleware('throttle:10,1')->name('course.enroll');

       Route::post('/admin/jobs/{job}/toggle-visibility', function (\App\Models\CareerJob $job) {
    $review = \App\Models\JobAdminReview::firstOrNew(['job_id' => $job->id]);

    if ($review->status === 'hidden') {
        $review->status = 'approved';
        $review->note = 'تم إعادة التفعيل بواسطة الأدمن';
    } else {
        $review->status = 'hidden';
        $review->note = 'تم إخفاء الوظيفة من المنصة';
    }

    $review->reviewed_by = auth()->id();
    $review->reviewed_at = now();
    $review->save();
    return back()->with('status', $review->status === 'hidden' ? 'تم إخفاء الوظيفة عن الطلاب بنجاح.' : 'تمت إعادة إظهار الوظيفة للطلاب.');
})->name('admin.jobs.toggle-visibility');



            Route::post('/certificates/issue', [\App\Http\Controllers\Center\CertificatesController::class, 'issue'])->name('center.certificates.issue');
    });
});

Route::view('/about', 'about')->name('about');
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

// Coming Soon
Route::get('/coming-soon', function () {
    return view('university.coming-soon');
})->name('coming-soon');
Route::get('/articles', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/workshops', [PublicWorkshopController::class, 'index'])->name('workshops.index');
Route::get('/workshops/{workshop:slug}', [PublicWorkshopController::class, 'show'])->name('workshops.show');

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


  Route::get('/articles', [StudentArticleController::class, 'index'])->name('student.articles.index');
    Route::post('/articles', [StudentArticleController::class, 'store'])->name('student.articles.store');
      //  Route::get('/dashboard', [StudentDashboardController::class, 'index'])
      //      ->name('student.dashboard');

Route::middleware('auth')->get('/training', [StudentTrainingController::class, 'index'])
    ->name('student.training');

          Route::post('/workshops/{workshop}/register', [PublicWorkshopController::class, 'register'])
        ->whereNumber('workshop')->name('workshops.register');
    Route::delete('/workshops/{workshop}/register', [PublicWorkshopController::class, 'cancel'])
        ->whereNumber('workshop')->name('workshops.cancel');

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
    Route::post('/courses/enroll', [StudentCourseController::class, 'enroll'])->name('student.courses.enroll');
    Route::post('/courses/unenroll', [StudentCourseController::class, 'unenroll'])->name('student.courses.unenroll');

    // المساقات المسجلة
    Route::get('/enrolled-courses', [StudentEnrolledCoursesController::class, 'index'])->name('student.enrolled-courses');
  Route::post('/courses/complete', [StudentEnrolledCoursesController::class, 'complete'])->name('student.courses.complete');

  });

///// نهاية الطالب

// -------------------------------------------------------------
// 2. مسارات أدمن المنح (Scholarship Admin Portal)
// -------------------------------------------------------------

// مسارات أدمن المنح محمية بالـ auth وبالميدل وير scholarship_admin
Route::middleware(['auth', 'scholarship_admin'])->prefix('scholarship-admin')->group(function () {
    Route::get('/create', [AdminScholarshipsController::class, 'create'])->name('scholarship-admin.create');
    Route::post('/store', [AdminScholarshipsController::class, 'store'])->name('scholarship-admin.store');
});
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
Route::get('/articles', [AdminArticleController::class, 'index'])
    ->name('admin.admin-articles');
Route::post('/articles', [AdminArticleController::class, 'store'])
    ->name('admin.admin-articles.store');
Route::get('/articles/export', [AdminArticleController::class, 'export'])
    ->name('admin.admin-articles.export');
Route::post('/articles/{article}/approve', [AdminArticleController::class, 'approve'])
    ->whereNumber('article')
    ->name('admin.admin-articles.approve');
Route::post('/articles/{article}/reject', [AdminArticleController::class, 'reject'])
    ->whereNumber('article')
    ->name('admin.admin-articles.reject');
Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])
    ->whereNumber('article')
    ->name('admin.admin-articles.destroy');


Route::post('workshops/{workshop}/reactivate', [AdminCentersController::class, 'reactivateWorkshop'])->name('workshops.reactivate');

 Route::post('workshops/{workshop}/recording', [AdminCentersController::class, 'attachRecording'])
     ->name('admin.workshops.recording');
 Route::delete('workshops/{workshop}/recording', [AdminCentersController::class, 'removeRecording'])
     ->name('admin.workshops.recording.remove');

Route::get('/reports', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'reports'])->name('admin.admin-reports');
    Route::view('/courses', 'admin.admin-courses')->name('admin.admin-courses');
    Route::view('/course-dashboard', 'admin.admin-course-dashboard')->name('admin.admin-course-dashboard');
Route::get('/jobs', [\App\Http\Controllers\Admin\AdminJobsController::class, 'index'])->name('admin.admin-jobs');
    Route::view('/questions', 'admin.admin-questions')->name('admin.admin-questions');



// -------------------------------------------------------------
// 1. مسارات أدمن المنصة العام (Admin Portal)
// -------------------------------------------------------------

    Route::get('/scholarships', [AdminScholarshipsController::class, 'adminIndex'])->name('admin.admin-scholarships');
    Route::patch('/scholarships/{scholarship}/toggle', [AdminScholarshipsController::class, 'toggleStatus'])->name('admin.scholarships.toggle');
    Route::delete('/scholarships/{scholarship}', [AdminScholarshipsController::class, 'destroy'])->name('admin.scholarships.destroy');





    Route::view('/partners', 'admin.admin-partners-analytics')->name('admin.admin-partners-analytics');
Route::get('/support', [\App\Http\Controllers\Admin\AdminSupportController::class, 'index'])->name('admin.admin-technical-support');
Route::patch('/support/{ticket}/toggle', [\App\Http\Controllers\Admin\AdminSupportController::class, 'toggleStatus'])->name('admin.support.toggle');
Route::get('/notifications', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('admin.admin-notifications');
Route::post('/notifications/read-all', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'markAllAsRead'])->name('admin.notifications.read-all');
Route::get('/users', [\App\Http\Controllers\Admin\AdminUserManagementController::class, 'index'])->name('admin.admin-user-management');


Route::get('/workshops', [\App\Http\Controllers\Admin\AdminCentersController::class, 'allWorkshops'])->name('admin.admin-workshops');
Route::get('/all-courses', [\App\Http\Controllers\Admin\AdminCentersController::class, 'allCourses'])->name('admin.admin-all-courses');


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


Route::get('/jobs', [\App\Http\Controllers\Admin\AdminJobsController::class, 'index'])->name('admin.admin-jobs');
Route::get('/centers', [AdminCentersController::class, 'index'])
    ->name('admin.admin-centers');

Route::patch('/centers/{center}/approve', [AdminCentersController::class, 'approveCenter'])
    ->whereNumber('center')
    ->name('admin.admin-centers.approve');

Route::patch('/centers/{center}/suspend', [AdminCentersController::class, 'suspend'])
    ->whereNumber('center')
    ->name('admin.admin-centers.suspend');

Route::patch('/centers/{center}/activate', [AdminCentersController::class, 'activate'])
    ->whereNumber('center')
    ->name('admin.admin-centers.activate');
Route::get('/courses/review', [AdminCentersController::class, 'pendingCourses'])
    ->name('admin.courses.review');
Route::get('/centers/{center}', [AdminCentersController::class, 'show'])
    ->whereNumber('center')
    ->name('admin.admin-centers.show');
Route::patch('/courses/{course}/approve', [AdminCentersController::class, 'approve'])
    ->whereNumber('course')
    ->name('admin.courses.approve');

Route::patch('/courses/{course}/reject', [AdminCentersController::class, 'reject'])
    ->whereNumber('course')
    ->name('admin.courses.reject');



    Route::patch('/workshops/{workshop}/approve', [AdminCentersController::class, 'approveWorkshop'])
    ->whereNumber('workshop')
    ->name('admin.workshops.approve');

Route::patch('/workshops/{workshop}/reject', [AdminCentersController::class, 'rejectWorkshop'])
    ->whereNumber('workshop')
    ->name('admin.workshops.reject');

Route::patch('/workshops/{workshop}/cancel', [AdminCentersController::class, 'cancelWorkshop'])
    ->whereNumber('workshop')
    ->name('admin.workshops.cancel');

    Route::view('/ai-assistant', 'admin.admin-ai-assistant')
        ->name('admin.admin-ai-assistant');

    Route::view('/settings', 'admin.admin-settings-general')
        ->name('admin.admin-settings-general');
Route::patch('/centers/{center}/members/{user}/role', [AdminCentersController::class, 'updateMemberRole'])
    ->whereNumber(['center', 'user'])
    ->name('admin.admin-centers.members.role');

Route::patch('/centers/{center}/members/{user}/toggle', [AdminCentersController::class, 'toggleMember'])
    ->whereNumber(['center', 'user'])
    ->name('admin.admin-centers.members.toggle');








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

        Route::redirect('/', '/center/dashboard');

        // Dashboard: متاح للجميع (بعد تسجيل الدخول)
        Route::get('/dashboard', CenterDashboardController::class)->name('center.dashboard');

        // الدورات
        Route::get('/courses', CenterCoursesController::class)
            ->middleware('center.permission:courses.view')
            ->name('center.courses');
        Route::get('/courses/create', [CenterCoursesController::class, 'create'])
            ->middleware('center.permission:courses.create')
            ->name('center.courses.create');
        Route::post('/courses', [CenterCoursesController::class, 'store'])
            ->middleware('center.permission:courses.create')
            ->name('center.courses.store');
        Route::patch('/courses/{course}/submit', [CenterCoursesController::class, 'submitForReview'])
            ->middleware('center.permission:courses.edit')->whereNumber('course')
            ->name('center.courses.submit');
        Route::get('/courses/{course}/edit', [CenterCoursesController::class, 'edit'])
            ->middleware('center.permission:courses.edit')
            ->name('center.courses.edit');
        Route::patch('/courses/{course}', [CenterCoursesController::class, 'update'])
            ->middleware('center.permission:courses.edit')
            ->name('center.courses.update');
     //   Route::patch('/courses/{course}/publish', [CenterCoursesController::class, 'publish'])
      //      ->middleware('center.permission:courses.publish')
         //   ->name('center.courses.publish');
        Route::post('/courses/{course}/restore', [CenterCoursesController::class, 'restore'])
            ->middleware('center.permission:courses.edit')
            ->name('center.courses.restore');
        Route::delete('/courses/{courseId}', [CenterCoursesController::class, 'destroy'])
            ->middleware(['center.access', 'throttle:30,1', 'center.permission:courses.delete'])
            ->name('center.courses.destroy');
        Route::get('/courses/archive', CenterCoursesArchiveController::class)
            ->middleware('center.permission:courses.view')
            ->name('center.courses.archive');

        // فورم تسجيل الدورة (يبنيه المركز) + إجابات الطلاب
        Route::get('/courses/{course}/form', [CenterCourseFormController::class, 'edit'])
            ->middleware('center.permission:courses.edit')->whereNumber('course')
            ->name('center.courses.form');
        Route::put('/courses/{course}/form', [CenterCourseFormController::class, 'update'])
            ->middleware('center.permission:courses.edit')->whereNumber('course')
            ->name('center.courses.form.update');
        Route::get('/courses/{course}/submissions', [CenterCourseFormController::class, 'submissions'])
            ->middleware('center.permission:courses.view')->whereNumber('course')
            ->name('center.courses.submissions');

        // الطلاب
        Route::get('/students', CenterStudentsController::class)
            ->middleware('center.permission:students.view')
            ->name('center.students');
        Route::post('/students', [CenterStudentsController::class, 'store'])
            ->middleware('center.permission:students.enroll')
            ->name('center.students.store');
        Route::patch('/students/{student}', [CenterStudentsController::class, 'update'])
            ->middleware('center.permission:students.edit')
            ->name('center.students.update');
        Route::delete('/students/{student}', [CenterStudentsController::class, 'destroy'])
            ->middleware('center.permission:students.delete')
            ->name('center.students.destroy');

        // الشهادات
        Route::get('/certificates', CenterCertificatesController::class)
            ->middleware('center.permission:certs.view')
            ->name('center.certificates');
        Route::post('/certificates', [CenterCertificatesController::class, 'store'])
            ->middleware('center.permission:certs.issue')
            ->name('center.certificates.store');
        Route::patch('/certificates/{certificate}/approve', [CenterCertificatesController::class, 'approve'])
            ->middleware(['center.access', 'center.permission:certs.issue'])
            ->name('center.certificates.approve');
        Route::delete('/certificates/{certificate}', [CenterCertificatesController::class, 'destroy'])
            ->middleware('center.permission:certs.revoke')
            ->name('center.certificates.destroy');

        // التقييمات
        Route::get('/reviews', CenterReviewsController::class)
            ->middleware('center.permission:reviews.view')
            ->name('center.reviews');
        Route::post('/reviews/{reviewId}/reply', [CenterReviewsController::class, 'reply'])
            ->middleware(['center.access', 'throttle:30,1', 'center.permission:reviews.reply'])
            ->name('center.reviews.reply');
        Route::patch('/reviews/{review}', [CenterReviewsController::class, 'update'])
            ->middleware('center.permission:reviews.reply')
            ->name('center.reviews.update');
        Route::delete('/reviews/{review}', [CenterReviewsController::class, 'destroy'])
            ->middleware('center.permission:reviews.delete')
            ->name('center.reviews.destroy');

        // الخصومات والعروض
        Route::get('/discounts', CenterDiscountsController::class)
            ->middleware('center.permission:discounts.view')
            ->name('center.discounts');
        Route::post('/discounts', [CenterDiscountsController::class, 'store'])
            ->middleware('center.permission:discounts.manage')
            ->name('center.discounts.store');
        Route::delete('/discounts/{discount}', [CenterDiscountsController::class, 'destroy'])
            ->middleware('center.permission:discounts.manage')
            ->name('center.discounts.destroy');
        Route::get('/promotions', CenterPromotionsController::class)
            ->middleware('center.permission:promotions.manage')
            ->name('center.promotions');

        // الفوترة والاشتراكات
        Route::get('/billing', CenterBillingController::class)
            ->middleware('center.permission:billing.view')
            ->name('center.billing');
        Route::post('/billing/export', [CenterBillingController::class, 'export'])
            ->middleware('center.permission:billing.view')
            ->name('center.billing.export');
        Route::get('/subscriptions', CenterSubscriptionsController::class)
            ->middleware('center.permission:billing.view')
            ->name('center.subscriptions');


            ////
                    Route::get('/workshops', [CenterWorkshopsController::class, 'index'])
            ->middleware('center.permission:workshops.view')->name('center.workshops');
        Route::get('/workshops/create', [CenterWorkshopsController::class, 'create'])
            ->middleware('center.permission:workshops.create')->name('center.workshops.create');
        Route::post('/workshops', [CenterWorkshopsController::class, 'store'])
            ->middleware('center.permission:workshops.create')->name('center.workshops.store');
        Route::get('/workshops/{workshop}/edit', [CenterWorkshopsController::class, 'edit'])
            ->whereNumber('workshop')->middleware('center.permission:workshops.edit')->name('center.workshops.edit');
        Route::patch('/workshops/{workshop}', [CenterWorkshopsController::class, 'update'])
            ->whereNumber('workshop')->middleware('center.permission:workshops.edit')->name('center.workshops.update');
        Route::patch('/workshops/{workshop}/submit', [CenterWorkshopsController::class, 'submit'])
            ->whereNumber('workshop')->middleware('center.permission:workshops.submit')->name('center.workshops.submit');
        Route::delete('/workshops/{workshop}', [CenterWorkshopsController::class, 'destroy'])
            ->whereNumber('workshop')->middleware('center.permission:workshops.delete')->name('center.workshops.destroy');

            Route::get('/workshops/{workshop}/registrations', [CenterWorkshopsController::class, 'registrations'])
    ->whereNumber('workshop')
    ->middleware('center.permission:workshops.view')
    ->name('center.workshops.registrations');
        // التقارير والمؤشرات
        Route::get('/reports', CenterReportsController::class)
            ->middleware('center.permission:reports.view')
            ->name('center.reports');

        // المؤهلات والاعتمادات
        Route::get('/qualification', CenterQualificationController::class)
            ->middleware('center.permission:profile.view')
            ->name('center.qualification');
        Route::post('/qualification', [CenterQualificationController::class, 'store'])
            ->middleware(['center.access', 'center.permission:profile.edit'])
            ->name('center.qualification.store');
        Route::delete('/qualification/{qualification}', [CenterQualificationController::class, 'destroy'])
            ->middleware('center.permission:profile.edit')
            ->name('center.qualification.destroy');

        // الدعم الفني
        Route::get('/support', CenterSupportController::class)
            ->middleware('center.permission:support.view')
            ->name('center.support');
        Route::post('/support', [CenterSupportController::class, 'store'])
            ->middleware('center.permission:support.create')
            ->name('center.support.store');
        Route::post('/support/{ticketId}/reply', [CenterSupportController::class, 'reply'])
            ->middleware(['center.access', 'throttle:30,1', 'center.permission:support.reply'])
            ->name('center.support.reply');
        Route::patch('/support/{ticket}/close', [CenterSupportController::class, 'close'])
            ->middleware('center.permission:support.create')
            ->name('center.support.close');

        // الإعدادات والملف الشخصي
        Route::get('/settings', CenterSettingsController::class)
            ->middleware('center.permission:settings.view')
            ->name('center.settings');
        Route::patch('/settings', [CenterSettingsController::class, 'update'])
            ->middleware(['center.access', 'throttle:30,1', 'center.permission:settings.edit'])
            ->name('center.settings.update');

        Route::get('/profile', CenterProfileController::class)
            ->middleware('center.permission:profile.view')
            ->name('center.profile');
        Route::get('/profile/edit', CenterProfileEditController::class)
            ->middleware('center.permission:profile.edit')
            ->name('center.profile.edit');
        Route::patch('/profile', [CenterProfileEditController::class, 'update'])
            ->middleware('center.permission:profile.edit')
            ->name('center.profile.update');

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


/// الاشعارات العامة
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [UserNotificationController::class, 'index'])->name('index');
    Route::get('/latest', [UserNotificationController::class, 'latest'])->name('latest');
    Route::post('/read-all', [UserNotificationController::class, 'readAll'])->name('readAll');
    Route::delete('/clear-read', [UserNotificationController::class, 'clearRead'])->name('clearRead');
    Route::get('/{userNotification}/read', [UserNotificationController::class, 'read'])->name('read');
    Route::post('/{userNotification}/mark-read', [UserNotificationController::class, 'markRead'])->name('markRead');
    Route::delete('/{userNotification}', [UserNotificationController::class, 'destroy'])->name('destroy');
});
