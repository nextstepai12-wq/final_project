<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use App\Models\CenterCourse;
use App\Models\CenterCourseForm;
use App\Models\CenterFormSubmission;
use App\Services\CourseExtras;
use Illuminate\Http\Request;

class CourseFormController extends Controller
{
    /** الدورة لازم تكون تابعة لمركز المستخدم الحالي */
    private function ownCourse(Request $request, $id): CenterCourse
    {
        $course = CenterCourse::findOrFail($id);
        abort_unless($course->center_id == $request->user()->center_id, 403);
        return $course;
    }

    public function edit(Request $request, $course)
    {
        $course = $this->ownCourse($request, $course);
        $form   = CenterCourseForm::firstOrNew(['center_course_id' => $course->id]);

        return view('center.course-form-builder', compact('course', 'form'));
    }

    public function update(Request $request, $course)
    {
        $course = $this->ownCourse($request, $course);

        $request->validate([
            'title'       => 'nullable|string|max:150',
            'intro'       => 'nullable|string|max:1000',
            'is_active'   => 'nullable|boolean',
            'fields_json' => 'required|json',
        ]);

        $fields = CourseExtras::cleanFormFields($request->fields_json);

        if (! $fields) {
            return back()->withErrors(['fields_json' => 'أضف حقل واحد على الأقل.'])->withInput();
        }

        CenterCourseForm::updateOrCreate(
            ['center_course_id' => $course->id],
            [
                'title'     => $request->title,
                'intro'     => $request->intro,
                'is_active' => $request->boolean('is_active'),
                'fields'    => $fields,
            ]
        );

        return back()->with('success', 'تم حفظ فورم التسجيل.');
    }

    public function submissions(Request $request, $course)
    {
        $course = $this->ownCourse($request, $course);
        $form   = CenterCourseForm::where('center_course_id', $course->id)->first();

        $submissions = CenterFormSubmission::with('user:id,name,email')
            ->where('center_course_id', $course->id)
            ->latest()->paginate(20);

        return view('center.course-form-submissions', compact('course', 'form', 'submissions'));
    }
}
