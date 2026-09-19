<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\LookupController;
use App\Http\Controllers\API\UniversityController;
use App\Http\Controllers\University\UniversitydashboardController;
use App\Http\Controllers\University\DeanshipFacultyController;
use App\Http\Controllers\University\MajorController;
use App\Http\Controllers\University\ScholarshipController;
<<<<<<< HEAD
use App\Http\Controllers\ScholarshipController as PublicScholarshipController;
use App\Http\Controllers\University\BrowseDeanshipsController;
use App\Http\Controllers\University\StudyPlanController;


use App\Http\Controllers\SurveyController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentSettingsController;
use App\Http\Controllers\StudentEnrolledCoursesController;

=======
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::get('/signup', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register']);
Route::post('/logout', function () { Auth::logout(); return redirect('/'); })->name('logout');

Route::get('/quiz', function () { return view('pages.quiz'); })->name('pages.quiz');
Route::get('/results', function () { return view('pages.results'); })->name('pages.results');
Route::get('/study-plan', function () { return view('pages.study-plan'); })->name('pages.study-plan');
<<<<<<< HEAD
Route::get('/universities', [HomeController::class, 'universities'])->name('universities.index');
Route::get('/universities/{university}', [HomeController::class, 'showUniversity'])->name('universities.show');
Route::get('/majors/{major}', [HomeController::class, 'showMajor'])->name('majors.show');
Route::get('/scholarships', [PublicScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [PublicScholarshipController::class, 'show'])->name('scholarships.show');

Route::middleware('auth')->group(function () {
    Route::get('/student/questionnaire', function () { return view('pages.quiz'); });
    Route::get('/quiz/questions', [SurveyController::class, 'getQuestions']);
    Route::post('/quiz/responses', [SurveyController::class, 'submitResponses']);
    Route::post('/quiz/generate-recommendations', [RecommendationController::class, 'generate']);
    Route::get('/results/data', [RecommendationController::class, 'show']);
    Route::get('/profile', [StudentProfileController::class, 'show'])->name('student.profile');
    Route::get('/pages/profile', [StudentProfileController::class, 'show'])->name('pages.profile');
    Route::get('/settings', [StudentSettingsController::class, 'edit'])->name('pages.settings');
    Route::put('/settings', [StudentSettingsController::class, 'update'])->name('student.settings.update');
    Route::put('/settings/password', [StudentSettingsController::class, 'updatePassword'])->name('student.settings.password');
    Route::get('/favorites', function () { return view('pages.favorites'); })->name('pages.favorites');
    Route::get('/student/study-plan/enrolled', [StudentEnrolledCoursesController::class, 'index'])->name('student.study-plan.enrolled');
=======

Route::middleware('auth')->group(function () {
    Route::get('/student/questionnaire', function () { return view('pages.quiz'); });
    Route::get('/profile', function () { return view('pages.profile'); })->name('pages.profile');
    Route::get('/settings', function () { return view('pages.student-settings'); })->name('pages.settings');
    Route::get('/favorites', function () { return view('pages.favorites'); })->name('pages.favorites');
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
});

Route::middleware(['auth', 'university'])->prefix('university')->group(function () {
    Route::get('/', [UniversitydashboardController::class, 'dashboard'])->name('university.dashboard');
    Route::get('/DeanshipFaculty', [DeanshipFacultyController::class, 'DeanshipFaculty'])->name('university.DeanshipFaculty');
    Route::get('/DeanshipFaculty/create', [DeanshipFacultyController::class, 'create'])->name('university.DeanshipFaculty.create');
    Route::post('/DeanshipFaculty', [DeanshipFacultyController::class, 'store'])->name('university.DeanshipFaculty.store');
    Route::get('/DeanshipFaculty/{deanshipFaculty}/edit', [DeanshipFacultyController::class, 'edit'])->name('university.DeanshipFaculty.edit');
    Route::put('/DeanshipFaculty/{deanshipFaculty}', [DeanshipFacultyController::class, 'update'])->name('university.DeanshipFaculty.update');
    Route::delete('/DeanshipFaculty/{deanshipFaculty}', [DeanshipFacultyController::class, 'destroy'])->name('university.DeanshipFaculty.destroy');    Route::get('/Majors', [MajorController::class, 'Majors'])->name('university.Majors');
    Route::post('/Majors', [MajorController::class, 'store'])->name('university.Majors.store');
    Route::put('/Majors/{major}', [MajorController::class, 'update'])->name('university.Majors.update');
    Route::delete('/Majors/{major}', [MajorController::class, 'destroy'])->name('university.Majors.destroy');
<<<<<<< HEAD

    Route::get('/browse-deanships', [BrowseDeanshipsController::class, 'index'])
    ->name('university.browse-deanships');

    Route::get('/browse-deanships/{deanshipFaculty}/majors', [BrowseDeanshipsController::class, 'majors'])
    ->name('university.browse.majors');

    // ── Study Plans (استيراد وربط AI Service) ──
    Route::prefix('study-plans')->name('university.study-plans.')->group(function () {
        Route::get('/', [StudyPlanController::class, 'index'])->name('index');
        Route::get('/create', [StudyPlanController::class, 'create'])->name('create');
        Route::post('/', [StudyPlanController::class, 'store'])->name('store');
        Route::get('/{studyPlan}/review', [StudyPlanController::class, 'review'])->name('review');
        Route::post('/{studyPlan}/validate', [StudyPlanController::class, 'validateData'])->name('validate');
        Route::post('/{studyPlan}/confirm', [StudyPlanController::class, 'confirm'])->name('confirm');
    });

});

use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentCourseController;

Route::middleware(['auth', 'student'])->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/study-plan', [StudentDashboardController::class, 'studyPlan'])->name('student.study-plan-view');
    Route::get('/enrolled-courses', [StudentDashboardController::class, 'enrolledCourses'])->name('student.enrolled-courses');
    Route::get('/study-plan/{studyPlan}/download-pdf', [StudentDashboardController::class, 'downloadPdf'])->name('student.study-plan.download-pdf');
    
    // API لحفظ وإزالة المواد
    Route::post('/courses/enroll', [StudentCourseController::class, 'enroll'])->name('student.courses.enroll');
    Route::post('/courses/unenroll', [StudentCourseController::class, 'unenroll'])->name('student.courses.unenroll');
=======
    Route::get('/Scholarships', [ScholarshipController::class, 'Scholarships'])->name('university.Scholarships');
    Route::get('/Scholarships/create', [ScholarshipController::class, 'create'])->name('university.Scholarships.create');
    Route::post('/Scholarships', [ScholarshipController::class, 'store'])->name('university.Scholarships.store');
    Route::get('/Scholarships/{scholarship}/edit', [ScholarshipController::class, 'edit'])->name('university.Scholarships.edit');
    Route::put('/Scholarships/{scholarship}', [ScholarshipController::class, 'update'])->name('university.Scholarships.update');
    Route::delete('/Scholarships/{scholarship}', [ScholarshipController::class, 'destroy'])->name('university.Scholarships.destroy');


});

Route::middleware(['auth', 'student'])->prefix('student')->group(function () {
    Route::get('/dashboard', function () { return view('student.dashboard'); })->name('student.dashboard');
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d
});
