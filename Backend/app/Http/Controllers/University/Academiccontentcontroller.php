<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use Illuminate\Support\Facades\Auth;

class AcademicContentController extends Controller
{
    /**
     * عرض صفحة "المحتوى الأكاديمي" (الكليات والعمادات سوا).
     * GET /university/academic-content
     */
    public function index()
    {
        $universityId = Auth::user()->university_id;

        $faculties = Faculty::where('university_id', $universityId)
            ->withCount('deanships')
            ->orderBy('name')
            ->get();

        $deanships = Deanship::where('university_id', $universityId)
            ->with('faculty')
            ->withCount('majors')
            ->orderBy('name')
            ->get();

        return view('university.academic-content', compact('faculties', 'deanships'));
    }
}
