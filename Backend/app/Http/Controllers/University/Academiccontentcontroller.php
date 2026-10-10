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
        $university = Auth::user()->university;
        abort_if(!$university, 403, 'لا توجد مؤسسة مرتبطة بهذا الحساب.');
        $showFaculties = !$university->isCollege();

        $faculties = $showFaculties
            ? Faculty::where('university_id', $university->id)
                ->withCount('deanships')
                ->orderBy('name')
                ->get()
            : collect();

        $deanships = Deanship::where('university_id', $university->id)
            ->with('faculty')
            ->withCount('majors')
            ->orderBy('name')
            ->get();

        return view('university.academic-content', compact('faculties', 'deanships', 'showFaculties'));
    }
}
