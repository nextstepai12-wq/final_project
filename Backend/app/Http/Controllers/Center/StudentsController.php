<?php

namespace App\Http\Controllers\Center;

use App\Models\CenterStudent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CenterAuditService;
use App\Services\CenterMetricsService;
use Symfony\Component\HttpFoundation\Response;

class StudentsController extends CenterController
{
    /**
     * عرض قائمة الطلاب لهذا المركز مع الإحصاءات السريعة.
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        $center = $this->center();
        $students = DB::table('center_students')
            ->where('center_id', $center->id)
            ->orderByDesc('created_at')
            ->paginate(25)->withQueryString();
        $studentCount = $students->total();
        $activeStudentCount = DB::table('center_students')->where('center_id', $center->id)->whereIn('status', ['active', 'enrolled'])->count();
        $graduatedStudentCount = DB::table('center_students')->where('center_id', $center->id)->whereIn('status', ['graduated', 'completed'])->count();
        $pendingStudentCount = DB::table('center_students')->where('center_id', $center->id)->whereIn('status', ['pending', 'pending_assessment'])->count();
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];
        $sidebarCertificateCount = $metrics['certificates'];

        return response()->view('center.students', compact(
            'center',
            'students',
            'studentCount',
            'activeStudentCount',
            'graduatedStudentCount',
            'pendingStudentCount',
            'sidebarCourseCount',
            'sidebarCertificateCount'
        ));
    }

    /**
     * إنشاء طالب جديد داخل المركز الحالي.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable'],
            'program_name' => ['nullable'],
        ]);

        // نضيف الطالب مع ربطه مباشرةً بالمركز الحالي.
        $studentId = DB::table('center_students')->insertGetId([
            'center_id' => $center->id,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'program_name' => $validated['program_name'] ?? null,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // نقوم بتسجيل كل إضافة في سجل التدقيق للتتبع.
        app(CenterAuditService::class)->log('student.created', null, [], ['student_id' => $studentId, 'center_id' => $center->id]);

        return back()->with('status', 'تم إضافة الطالب.');
    }

    /**
     * تحديث بيانات طالب مرتبط بهذا المركز.
     *
     * @param  Request  $request
     * @param  int  $studentId
     * @return RedirectResponse
     */
    public function update(Request $request, int $studentId): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable'],
            'program_name' => ['nullable'],
        ]);

        // نحدّث الطالب فقط إذا كان يخص المركز الحالي، ومنع تجاوز السجل.
        DB::table('center_students')
            ->where('center_id', $center->id)
            ->where('id', $studentId)
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'program_name' => $validated['program_name'] ?? null,
                'updated_at' => now(),
            ]);

        app(CenterAuditService::class)->log('student.updated', null, [], ['student_id' => $studentId, 'center_id' => $center->id]);

        return back()->with('status', 'تم تحديث الطالب.');
    }

    /**
     * حذف طالب مرتبط بالمركز الحالي فقط.
     *
     * @param  int  $studentId
     * @return RedirectResponse
     */
    public function destroy(int $studentId): RedirectResponse
    {
        $center = $this->center();

        // نزيل الطالب فقط إذا كان يخص هذا المركز، ثم نسجل الحذف.
        $deleted = DB::table('center_students')
            ->where('center_id', $center->id)
            ->where('id', $studentId)
            ->delete();

        if ($deleted) {
            app(CenterAuditService::class)->log('student.deleted', null, [], ['student_id' => $studentId, 'center_id' => $center->id]);
        }

        return back()->with('status', 'تم حذف الطالب.');
    }
}

/*
ملاحظات الصيانة:
- تم تقييد جميع عمليات الطالب بالمركز الحالي فقط.
- تم توثيق كل عملية كتابة في سجل التدقيق.
- لا يطلب هذا الملف تعديل أي Blade أو واجهة خارج النطاق المطلوب.
*/
