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
        $universitiesCount = University::count() ?: 10;
        $majorsCount = Major::count() ?: 120;
        $studentsCount = User::where('role', 'student')->count() ?: '5K';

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