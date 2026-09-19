<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\University;
use App\Models\Major;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $universitiesCount = University::count() ?: 10;
        $majorsCount = Major::count() ?: 120;
        $studentsCount = User::where('role', 'student')->count() ?: '5K';
=======
        $universitiesCount = University::count();
        $majorsCount = Major::count();
        $studentsCount = User::where('role', 'student')->count();

        // Ensure some nice baseline display if DB is empty for demo
        if ($universitiesCount == 0) $universitiesCount = 10;
        if ($majorsCount == 0) $majorsCount = 120;
        if ($studentsCount == 0) $studentsCount = '5K';
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d

        return view('index', compact('universitiesCount', 'majorsCount', 'studentsCount'));
    }

    public function universities()
    {
        // جلب جميع الجامعات مع العلاقات المطلوبة لحساب الإحصائيات (لتجنب N+1)
        $universities = University::with(['deanships.majors', 'faculties.majors'])->get(); 
        
        foreach ($universities as $uni) {
            $uni->deanships_count = $uni->deanships->count() + $uni->faculties->count();
            $uni->majors_count = $uni->deanships->sum(fn($d) => $d->majors->count()) 
                               + $uni->faculties->sum(fn($f) => $f->majors->count());
        }

        return view('universities', compact('universities'));
    }

    public function showUniversity(University $university)
    {
        // تحميل العمادات والكليات مع التخصصات التابعة لها — eager loading لتجنب N+1
        $university->load(['deanships.majors', 'faculties.majors', 'scholarships']);

        // دمج العمادات والكليات في collection واحدة كما يتوقع الـ view
        $university->deanshipsFaculties = $university->deanships->concat($university->faculties);

        // حساب الإحصائيات في Controller وليس في Blade
        $deanshipsCount = $university->deanshipsFaculties->count();
        $majorsCount = $university->deanshipsFaculties->sum(fn($d) => $d->majors->count());

        return view('university-details', compact('university', 'deanshipsCount', 'majorsCount'));
    }

    public function showMajor(Major $major)
    {
        $major->load(['faculty.university', 'deanship.university', 'highSchoolBranches']);
        
        $matchPercent = 0;
        if (\Illuminate\Support\Facades\Auth::check()) {
            $recommendation = \App\Models\RecommendationResult::where('user_id', \Illuminate\Support\Facades\Auth::id())
                ->where('major_id', $major->id)
                ->first();
            if ($recommendation) {
                $matchPercent = $recommendation->match_percentage;
            }
        }

        return view('major-details', compact('major', 'matchPercent'));
    }
}