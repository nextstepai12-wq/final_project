<?php

namespace App\Http\Controllers\Center;

use App\Models\CenterCourse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\CenterAuditService;
use Symfony\Component\HttpFoundation\Response;
use App\Services\CenterMetricsService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CoursesController extends CenterController
{
    use AuthorizesRequests;

    /**
     * عرض قائمة الدورات المسؤولة عنها لهذا المركز.
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        $center = $this->center();
        // نستدعي خدمة الإحصاءات الموحدة لبيانات السايدبار.
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];
        $sidebarStudentCount = $metrics['students'];
        $sidebarCertificateCount = $metrics['certificates'];
        $courses = DB::table('center_courses as courses')
            ->where('courses.center_id', $center->id)
            ->leftJoin('center_enrollments as enrollments', 'enrollments.center_course_id', '=', 'courses.id')
            ->select('courses.*', DB::raw('COUNT(enrollments.id) as enrollment_count'))
            ->groupBy('courses.id')
            ->orderByDesc('courses.created_at')
            ->paginate(25)->withQueryString();
        $courseCount = $courses->total();
        $publishedCourseCount = DB::table('center_courses')->where('center_id', $center->id)->where('status', 'published')->count();
        $draftCourseCount = DB::table('center_courses')->where('center_id', $center->id)->where('status', 'draft')->count();
        $enrollmentCount = DB::table('center_enrollments as enrollments')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)->count();

        return response()->view('center.courses', compact(
            'center',
            'courses',
            'courseCount',
            'publishedCourseCount',
            'draftCourseCount',
            'enrollmentCount',
            'sidebarCourseCount',
            'sidebarStudentCount',
            'sidebarCertificateCount'
        ));
    }

    /**
     * إنشاء دورة جديدة داخل مركز المستخدم المسجل.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['nullable', 'string'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced,all'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        // نقوم بإدراج الدورة المرتبطة بالمركز الحالي فقط.
        $courseId = DB::table('center_courses')->insertGetId([
            'center_id' => $center->id,
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'level' => $validated['level'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'price' => $validated['price'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // نسجل العملية في سجل التدقيق مع المحافظة على القيد الحالي للمركز.
        app(CenterAuditService::class)->log('course.created', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return back()->with('status', 'تم إنشاء الدورة.');
    }

    /**
     * عرض شاشة تعديل دورة داخل نفس المركز.
     *
     * @param  int  $courseId
     * @return \Illuminate\View\View
     */
    public function edit(int $courseId)
    {
        $center = $this->center();
        // نتحقق من أن الدورة تنتمي إلى المركز الحالي قبل فتح شاشة التعديل.
        $course = CenterCourse::query()->where('center_id', $center->id)->findOrFail($courseId);

        return view('center.courses.edit', compact('course'));
    }

    /**
     * تحديث بيانات دورة مرتبطة بهذا المركز.
     *
     * @param  Request  $request
     * @param  int  $courseId
     * @return RedirectResponse
     */
    public function update(Request $request, int $courseId): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'category' => ['nullable', 'string'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced,all'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        // نحدّث السجل فقط إذا كانت الدورة تخص هذا المركز لتفادي تعدي الصلاحيات.
        DB::table('center_courses')
            ->where('center_id', $center->id)
            ->where('id', $courseId)
            ->update([
                'title' => $validated['title'],
                'category' => $validated['category'] ?? null,
                'level' => $validated['level'] ?? null,
                'duration' => $validated['duration'] ?? null,
                'price' => $validated['price'] ?? null,
                'description' => $validated['description'] ?? null,
                'updated_at' => now(),
            ]);

        app(CenterAuditService::class)->log('course.updated', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return back()->with('status', 'تم التحديث.');
    }

    /**
     * نشر الدورة الحالية وتحديث وقت النشر.
     *
     * @param  int  $courseId
     * @return RedirectResponse
     */
    public function publish(int $courseId): RedirectResponse
    {
        $center = $this->center();

        // نحدّث حالة الدورة فقط إن كانت من هذا المركز، ثم نحدّث وقت النشر.
        DB::table('center_courses')
            ->where('center_id', $center->id)
            ->where('id', $courseId)
            ->update([
                'status' => 'published',
                'published_at' => now(),
                'updated_at' => now(),
            ]);

        app(CenterAuditService::class)->log('course.published', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return back()->with('status', 'تم النشر.');
    }

    /**
     * استعادة الدورة من حالة الأرشفة إلى المسودة.
     *
     * @param  int  $courseId
     * @return RedirectResponse
     */
    public function restore(int $courseId): RedirectResponse
    {
        $center = $this->center();

        // نعيد الدورة إلى الحالة المسودة واليوم الذي تم نشرها يصبح فارغاً.
        DB::table('center_courses')
            ->where('center_id', $center->id)
            ->where('id', $courseId)
            ->update([
                'status' => 'draft',
                'published_at' => null,
                'updated_at' => now(),
            ]);

        app(CenterAuditService::class)->log('course.restored', null, [], ['course_id' => $courseId, 'center_id' => $center->id]);

        return back()->with('status', 'تم الاستعادة.');
    }

    public function destroy(int $courseId): RedirectResponse
    {
        $center = $this->center();
        $course = CenterCourse::query()->findOrFail($courseId);
        // نتحقق من ملكية الدورة عبر Policy قبل تنفيذ الأرشفة.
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

}

/*
ملاحظات الصيانة:
- تم حصر كل عملية كتابة داخل المركز الحالي قبل تنفيذ التحديث.
- لا يتم تعديل Blade أو ملفات الواجهة؛ كل التحديثات موجهة للـ backend فقط.
- تم الاعتماد على سجل التدقيق والتوثيق المباشر لكل إجراء.
*/
