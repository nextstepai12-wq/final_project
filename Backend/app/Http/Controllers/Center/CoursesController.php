<?php

namespace App\Http\Controllers\Center;

use App\Models\CenterCourse;
use App\Models\CenterCourseForm;
use App\Services\CenterAuditService;
use App\Services\CenterMetricsService;
use App\Services\CourseExtras;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CoursesController extends CenterController
{
    use AuthorizesRequests;

    /** حالة الدورة لما المركز يضغط "إرسال للنشر" */
    private const REVIEW_STATUS = 'pending_review';

    /** قائمة دورات المركز */
   public function __invoke(): Response
{
    $center = $this->center();

    // استعلام واحد للأرقام الثلاثة بدل ثلاثة
    $stats = DB::table('center_courses')
        ->where('center_id', $center->id)
        ->selectRaw("count(*) as total,
                     count(*) filter (where status = 'published') as published,
                     count(*) filter (where status = 'draft') as draft")
        ->first();

    $courses = DB::table('center_courses as courses')
        ->where('courses.center_id', $center->id)
        ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
        ->select('courses.*', DB::raw('COUNT(enrollments.id) as enrollment_count'))
        ->groupBy('courses.id')
        ->orderByDesc('courses.created_at')
        ->simplePaginate(25)->withQueryString();   // بدون استعلام count إضافي

    $forms = \App\Models\CenterCourseForm::whereIn('center_course_id', $courses->pluck('id'))
        ->get()->keyBy('center_course_id');

    $courseCount          = $stats->total;
    $publishedCourseCount = $stats->published;
    $draftCourseCount     = $stats->draft;
    $enrollmentCount      = DB::table('center_enrollments as e')
        ->join('center_courses as c', 'c.id', '=', 'e.center_course_id')
        ->where('c.center_id', $center->id)->count();

    return response()->view('center.courses', compact(
        'center', 'courses', 'forms', 'courseCount',
        'publishedCourseCount', 'draftCourseCount', 'enrollmentCount'
    ));
}

    /** صفحة "إضافة دورة" */
    public function create()
    {
        return view('center.courses.create');
    }

    /** حفظ الدورة (بياناتها + محتواها + فورم التسجيل) بضغطة وحدة */
    public function store(Request $request): RedirectResponse
    {
        $center = $this->center();
        $request->validate(CourseExtras::rules());

        $sendForReview = $request->input('submit_action') === 'review';

        // "إرسال للنشر" لازم يكون معاه فورم تسجيل
        if ($sendForReview) {
            if (! CourseExtras::cleanFormFields($request->input('reg_form_json'))) {
                return back()->withInput()->withErrors([
                    'reg_form_json' => 'أضف فورم تسجيل واحد على الأقل قبل الإرسال للنشر.',
                ]);
            }
            $request->merge(['reg_form_active' => true]);
        }

        $status = $sendForReview ? self::REVIEW_STATUS : 'draft';
$courseId = DB::transaction(function () use ($request, $center, $status) {
    $columns = CourseExtras::columns($request);

    $id = DB::table('center_courses')->insertGetId($columns + [
        'slug'       => $this->uniqueSlug($columns['title'] ?? (string) $request->input('title')),
        'center_id'  => $center->id,
        'created_by' => auth()->id(),
        'status'     => $status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    CourseExtras::saveForm($id, $request);

    return $id;
});

        app(CenterAuditService::class)->log(
            $sendForReview ? 'course.submitted' : 'course.created',
            null, [], ['course_id' => $courseId, 'center_id' => $center->id]
        );

        return redirect()->route('center.courses')->with('status', $sendForReview
            ? 'تم إرسال الدورة للنشر.'
            : 'تم حفظ الدورة كمسودة.');
    }

    /** صفحة تعديل دورة داخل نفس المركز */
    public function edit(int $courseId)
    {
        $center = $this->center();
        $course = CenterCourse::query()->where('center_id', $center->id)->findOrFail($courseId);
        $form   = CenterCourseForm::where('center_course_id', $course->id)->first();

        return view('center.courses.edit', compact('course', 'form'));
    }

    /** تحديث بيانات الدورة ومحتواها (الفورم بيتعدّل من مودال الصفحة عبر form.update) */
    public function update(Request $request, int $courseId): RedirectResponse
    {
        $center = $this->center();
        $request->validate(CourseExtras::rules());

        CenterCourse::query()->where('center_id', $center->id)->findOrFail($courseId);

        DB::transaction(function () use ($request, $center, $courseId) {
            DB::table('center_courses')
                ->where('center_id', $center->id)
                ->where('id', $courseId)
                ->update(CourseExtras::columns($request) + ['updated_at' => now()]);

            CourseExtras::saveForm($courseId, $request);
        });

        app(CenterAuditService::class)->log('course.updated', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return redirect()->route('center.courses')->with('status', 'تم تحديث الدورة.');
    }


    public function restore(int $courseId): RedirectResponse
    {
        $center = $this->center();

        DB::table('center_courses')
            ->where('center_id', $center->id)
            ->where('id', $courseId)
            ->update(['status' => 'draft', 'published_at' => null, 'updated_at' => now()]);

        app(CenterAuditService::class)->log('course.restored', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return back()->with('status', 'تم الاستعادة.');
    }

    public function destroy(int $courseId): RedirectResponse
    {
        $center = $this->center();
        $course = CenterCourse::query()->findOrFail($courseId);
        $this->authorize('delete', $course);

        DB::transaction(function () use ($courseId, $center): void {
            $query = DB::table('center_courses')->where('id', $courseId);
            if (Schema::hasColumn('center_courses', 'deleted_at')) {
                $query->update(['deleted_at' => now(), 'updated_at' => now()]);
            } else {
                $query->update(['status' => 'archived', 'updated_at' => now()]);
            }
            app(CenterAuditService::class)->log('course.archived', null, [], ['course_id' => $courseId]);
        });

        return back()->with('status', 'تمت أرشفة الدورة.');
    }



    /** slug فريد: يحافظ على الحروف العربية ويضيف رقمًا عند التكرار */
private function uniqueSlug(string $title): string
{
    $base = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', $title), '-');
    $base = $base !== '' ? mb_strtolower($base) : 'course';
    $base = mb_substr($base, 0, 150); // حتى لا يتجاوز طول العمود

    $slug = $base;
    $i = 2;

    while (DB::table('center_courses')->where('slug', $slug)->exists()) {
        $slug = $base . '-' . $i++;
    }

    return $slug;
}


public function submitForReview(int $courseId): RedirectResponse
{
    $center = $this->center();

    // لازم يكون عندها فورم تسجيل قبل الإرسال (نفس شرط store)
    $form = CenterCourseForm::where('center_course_id', $courseId)->first();
    if (! $form || empty($form->fields)) {
        return back()->withErrors([
            'submit' => 'أضف فورم تسجيل واحد على الأقل قبل الإرسال للمراجعة.',
        ]);
    }

    $updated = DB::table('center_courses')
        ->where('center_id', $center->id)
        ->where('id', $courseId)
        ->where('status', 'draft')
        ->update(['status' => self::REVIEW_STATUS, 'updated_at' => now()]);

    if ($updated) {
        app(CenterAuditService::class)->log(
            'course.submitted', null, [], ['course_id' => $courseId, 'center_id' => $center->id]
        );
    }

    return back()->with('status', 'تم إرسال الدورة للأدمن للمراجعة.');
}
}
