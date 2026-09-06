<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Center\CenterDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\University\AcademicContentController;
use App\Http\Controllers\University\BrowseDeanshipsController;
use App\Http\Controllers\University\DeanshipController;
use App\Http\Controllers\University\FacultyController;
use App\Http\Controllers\University\MajorController;
use App\Http\Controllers\University\ScholarshipController;
use App\Http\Controllers\University\Settingsdashboardcontroller;
use App\Http\Controllers\University\StatisticsController;
use App\Http\Controllers\University\StudyPlanController;
use App\Http\Controllers\University\UniversitydashboardController;
use App\Http\Controllers\University\UniversityProfileController;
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
})->name('coming.soon');


/*
|--------------------------------------------------------------------------
| المستخدم المسجل دخول
|--------------------------------------------------------------------------
| Routes مشتركة بين أنواع الحسابات المختلفة
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | تسجيل الخروج
    |--------------------------------------------------------------------------
    | جميع الحسابات:
    | طالب / جامعة / مركز / أدمن
    | وبعد تسجيل الخروج يرجع للرئيسية
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [WebAuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | تغيير كلمة المرور
    |--------------------------------------------------------------------------
    */

    Route::get('/change-password', [WebAuthController::class, 'showChangePassword'])
        ->name('change-password.show');

    Route::post('/change-password', [WebAuthController::class, 'changePassword'])
        ->name('change-password.submit');
});


/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
| جميع صفحات الطالب تحتاج:
| auth + student middleware
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | لوحة الطالب العادي
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {
            return view('student.dashboard');
        })->name('student.dashboard');


        /*
        |--------------------------------------------------------------------------
        | لوحة الطالب الجامعي
        |--------------------------------------------------------------------------
        */

        Route::get('/university-dashboard', function () {
            return view('student.university-dashboard');
        })->name('student.university.dashboard');


        /*
        |--------------------------------------------------------------------------
        | الاستبيان / الاختبار
        |--------------------------------------------------------------------------
        */

        Route::get('/questionnaire', function () {
            return view('pages.quiz');
        })->name('pages.quiz');


        /*
        |--------------------------------------------------------------------------
        | الملف الشخصي
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', function () {
            return view('pages.profile');
        })->name('pages.profile');


        /*
        |--------------------------------------------------------------------------
        | إعدادات الطالب
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', function () {
            return view('pages.student-settings');
        })->name('pages.settings');


        /*
        |--------------------------------------------------------------------------
        | المفضلة
        |--------------------------------------------------------------------------
        */

        Route::get('/favorites', function () {
            return view('pages.favorites');
        })->name('pages.favorites');
    });






        /*
        |--------------------------------------------------------------------------
        | الاستبيان / النتيجة
        |--------------------------------------------------------------------------
        */

        Route::get('/results', function () {
            return view('pages.results');
        })->name('pages.results');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| الأدمن فقط
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // لوحة تحكم الأدمن
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });


/*
|--------------------------------------------------------------------------
| University Routes
|--------------------------------------------------------------------------
| حساب الجامعة فقط
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'university'])
    ->prefix('university')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [UniversitydashboardController::class, 'dashboard'])
            ->name('university.dashboard');

        Route::get('/overview', [UniversitydashboardController::class, 'overview'])
            ->name('university.overview');

        Route::get('/students', [UniversitydashboardController::class, 'students'])
            ->name('university.students');


        /*
        |--------------------------------------------------------------------------
        | Majors - التخصصات
        |--------------------------------------------------------------------------
        */

        Route::get('/majors', [MajorController::class, 'Majors'])
            ->name('university.majors');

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

                // عرض الخطط
                Route::get('/', [StudyPlanController::class, 'index'])
                    ->name('index');

                // إضافة خطة
                Route::get('/create', [StudyPlanController::class, 'create'])
                    ->name('create');

                Route::post('/', [StudyPlanController::class, 'store'])
                    ->name('store');

                // مراجعة الخطة
                Route::get('/{studyPlan}/review', [StudyPlanController::class, 'review'])
                    ->name('review');

                // التحقق من بيانات الخطة
                Route::post('/{studyPlan}/validate', [StudyPlanController::class, 'validateData'])
                    ->name('validate');

                // اعتماد الخطة
                Route::post('/{studyPlan}/confirm', [StudyPlanController::class, 'confirm'])
                    ->name('confirm');
            });
    });


/*
|--------------------------------------------------------------------------
| Center Routes
|--------------------------------------------------------------------------
| حساب المركز فقط
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'center'])
    ->prefix('center')
    ->group(function () {

        // لوحة تحكم المركز
        Route::get('/', [CenterDashboardController::class, 'dashboard'])
            ->name('center.dashboard');
    });
