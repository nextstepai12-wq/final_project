<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StudentEnrolledCoursesController extends Controller
{
    public function index()
    {
        $enrolledCourses = Auth::user()
            ->studentCourses()
            ->with('studyPlanCourse.course')
            ->where('status', 'enrolled')
            ->get()
            ->groupBy(function ($studentCourse) {
                $planCourse = $studentCourse->studyPlanCourse;

                return 'السنة ' . $planCourse->year_number . ' - الفصل ' . $planCourse->semester_number;
            });

        return view('student.study-plan2', compact('enrolledCourses'));
    }
}
