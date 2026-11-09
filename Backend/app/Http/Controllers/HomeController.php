<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\University;
use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\User;
use App\Models\StudentArticle;
class HomeController extends Controller
{

public function index()
{
    // منع حساب الجامعة من دخول الصفحة الرئيسية العامة
    if (auth()->check() && auth()->user()->role === 'university') {
        return redirect()->route('university.dashboard');
    }

    // حساب الإحصائيات
    $universitiesCount = University::count();
    $majorsCount = Major::count();
    $studentsCount = User::where('role', 'student')->count();
    $articles = StudentArticle::approved()->latest()->take(3)->get();

    return view('index', compact(
        'universitiesCount',
        'majorsCount',
        'studentsCount'
    ));
}





public function universities()
{
 $universities = University::query()
    ->where('status', 'active')
    ->with(['faculties.majors', 'deanships.majors'])
    ->withCount(['faculties', 'deanships', 'studentProfiles as students_count'])
    ->get()
    ->each(function ($uni) {
        $uni->majors_count = $uni->faculties->pluck('majors')->flatten()
            ->merge($uni->deanships->pluck('majors')->flatten())
            ->pluck('id')->unique()->count();
    });
    $favoriteIds = auth()->check()
        ? auth()->user()->favorites()
            ->where('favorite_type', 'university')
            ->pluck('favorite_id')->all()
        : [];

    $articles = StudentArticle::latest()->take(3)->get();

    $favoriteArticleIds = auth()->check()
        ? auth()->user()->favorites()
            ->where('favorite_type', 'article')
            ->pluck('favorite_id')->all()
        : [];

    return view('universities', compact(
        'universities', 'favoriteIds', 'articles', 'favoriteArticleIds'
    ));
}
  public function showUniversity(University $university)
{
    // 1. تحميل الكليات والعمادات مع تخصصاتها والمنح الدراسية
    $university->load([
        'faculties.majors',
        'deanships.majors',
        'scholarships'
    ]);

    // عدد الطلاب (الطلاب اللي حددوا هالجامعة كجامعتهم الحالية)
    $university->loadCount(['studentProfiles as students_count']);

    // 2. حساب عدد الكليات والعمادات
    $facultiesCount = $university->faculties->count();
    $deanshipsCount = $university->deanships->count();

    // 3. حساب إجمالي التخصصات
    $facultiesMajorsCount = $university->faculties->sum(
        fn($faculty) => $faculty->majors->count()
    );

    $deanshipsMajorsCount = $university->deanships->sum(
        fn($deanship) => $deanship->majors->count()
    );

    $totalMajorsCount = $facultiesMajorsCount + $deanshipsMajorsCount;

    return view('university-details', compact(
        'university',
        'facultiesCount',
        'deanshipsCount',
        'totalMajorsCount'
    ));
}

public function showMajor(Major $major)
{
    $major->load(['faculty.university', 'highSchoolBranches']);

    $user = auth()->user();
    $matchPercent = null;
    $majorSaved = false;

    if ($user) {
        $majorSaved = $user->favorites()
            ->where('favorite_type', 'major')
            ->where('favorite_id', $major->id)
            ->exists();
    }

    if ($user && $user->role === 'student') {
        $matchPercent = RecommendationResult::query()
            ->where('user_id', $user->id)
            ->where('major_id', $major->id)
            ->value('match_percentage');
    }

    return view('major-details', compact('major', 'matchPercent', 'majorSaved'));
}
}
