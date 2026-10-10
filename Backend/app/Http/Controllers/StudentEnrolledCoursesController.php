<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class StudentEnrolledCoursesController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('profile.currentMajor', 'profile.currentUniversity');
        $major = $user->profile?->currentMajor;
        $university = $user->profile?->currentUniversity;

        $studyPlan = null;
        if ($major) {
            $query = \App\Models\StudyPlan::with('studyPlanCourses.course')
                ->where('major_id', $major->id)
                ->where('status', 'confirmed')
                ->where('is_current', true);

            if ($university) {
                $query->where('university_id', $university->id);
            }
            $studyPlan = $query->first();
        }

        $yearNames = [1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة', 4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة'];
        $semNames  = [1 => 'الفصل الأول', 2 => 'الفصل الثاني', 3 => 'الفصل الصيفي'];

        $enrolledCourses = $user->studentCourses()
            ->with('studyPlanCourse.course')
            ->where('status', 'enrolled')
            ->get()
            ->filter(fn ($sc) => $sc->studyPlanCourse)
            ->groupBy(function ($sc) use ($yearNames, $semNames) {
                $pc = $sc->studyPlanCourse;

                return ($yearNames[$pc->year_number] ?? "السنة {$pc->year_number}")
                    . ' - '
                    . ($semNames[$pc->semester_number] ?? "الفصل {$pc->semester_number}");
            });

        return view('student.enrolled-courses', compact('user', 'major', 'studyPlan', 'enrolledCourses'));
    }

    public function complete(Request $request)
{
    $data = $request->validate(['student_course_id' => ['required', 'integer']]);

    $sc = Auth::user()->studentCourses()
        ->where('id', $data['student_course_id'])
        ->where('status', 'enrolled')
        ->first();

    if (!$sc) {
        return response()->json(['success' => false, 'message' => 'المساق غير موجود'], 404);
    }

    $sc->status = 'completed';
    $sc->save();

    return response()->json(['success' => true]);
}
}
