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
        // جلب جميع الجامعات من قاعدة البيانات
        $universities = University::all();

        return view('universities', compact('universities'));
    }

    public function showUniversity(University $university)
    {
        // 1. تحميل الكليات والعمادات مع تخصصاتها والمنح الدراسية
        $university->load([
            'faculties.majors',
            'deanships.majors',
            'scholarships'
        ]);

        // 2. حساب عدد الكليات والعمادات
        $facultiesCount = $university->faculties->count();
        $deanshipsCount = $university->deanships->count();

        // 3. حساب إجمالي التخصصات (مجموع تخصصات الكليات + مجموع تخصصات العمادات)
        $facultiesMajorsCount = $university->faculties->sum(fn($faculty) => $faculty->majors->count());
        $deanshipsMajorsCount = $university->deanships->sum(fn($deanship) => $deanship->majors->count());

        $totalMajorsCount = $facultiesMajorsCount + $deanshipsMajorsCount;

        return view('university-details', compact(
            'university',
            'facultiesCount',
            'deanshipsCount',
            'totalMajorsCount'
        ));
    }
}
