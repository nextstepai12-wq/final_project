<?php

namespace App\Http\Controllers;

use App\Models\StudentCourse;
use App\Models\StudyPlanCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentCourseController extends Controller
{
    /**
     * تسجيل مساق للطالب
     */
    public function enroll(Request $request)
    {
        $request->validate([
            'course_code' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 401);
        }

        // البحث عن المادة في خطة الطالب
        $major = $user->profile?->currentMajor;
        if (!$major) {
            return response()->json(['success' => false, 'message' => 'لم يتم تحديد التخصص'], 404);
        }

        $studyPlan = $major->studyPlans()->first();
        if (!$studyPlan) {
            return response()->json(['success' => false, 'message' => 'لا توجد خطة دراسية للتخصص'], 404);
        }

        // إيجاد المادة بالرمز
        $studyPlanCourse = StudyPlanCourse::where('study_plan_id', $studyPlan->id)
            ->whereHas('course', function ($q) use ($request) {
                $q->where('code', $request->course_code);
            })->first();

        if (!$studyPlanCourse) {
            return response()->json(['success' => false, 'message' => 'المادة غير موجودة في خطتك الدراسية'], 404);
        }

        // إضافة المادة أو تحديثها
        $studentCourse = StudentCourse::updateOrCreate(
            [
                'user_id' => $user->id,
                'study_plan_course_id' => $studyPlanCourse->id,
            ],
            [
                'status' => 'enrolled',
            ]
        );

        return response()->json([
            'success' => true, 
            'message' => 'تم تسجيل المادة بنجاح',
            'data' => $studentCourse
        ]);
    }

    /**
     * حذف مساق من الطالب
     */
    public function unenroll(Request $request)
    {
        $request->validate([
            'course_code' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 401);
        }

        // يجب إيجاد المادة أولاً 
        $studentCourse = StudentCourse::where('user_id', $user->id)
            ->whereHas('studyPlanCourse.course', function ($q) use ($request) {
                $q->where('code', $request->course_code);
            })->first();

        if ($studentCourse) {
            $studentCourse->delete();
            return response()->json(['success' => true, 'message' => 'تم حذف المادة بنجاح']);
        }

        return response()->json(['success' => false, 'message' => 'المادة غير مسجلة أصلاً'], 404);
    }
}
