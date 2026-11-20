<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCentersController extends Controller
{
    /** قائمة المراكز + الإحصائيات */
    public function index(Request $request)
    {
        $stats = DB::table('centers')->selectRaw("
            count(*) as total,
            count(*) filter (where status = 'active') as active,
            count(*) filter (where status = 'pending') as pending,
            count(*) filter (where status = 'suspended') as suspended
        ")->first();

        $coursesStats = DB::table('center_courses')->selectRaw("
            count(*) filter (where status = 'published' and (price is null or price = 0)) as free_courses,
            count(*) filter (where status = 'published' and price > 0) as paid_courses,
            count(*) filter (where status = 'pending_review') as pending_courses
        ")->first();

        $centers = DB::table('centers as c')
            ->leftJoin('center_courses as cc', 'cc.center_id', '=', 'c.id')
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('c.name', 'ilike', $s)
                    ->orWhere('c.name_en', 'ilike', $s)
                    ->orWhere('c.city', 'ilike', $s));
            })
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('c.status', $request->status))
            ->when($request->program === 'free', fn ($q) => $q->havingRaw("count(cc.id) filter (where cc.status = 'published' and (cc.price is null or cc.price = 0)) > 0"))
->when($request->program === 'paid', fn ($q) => $q->havingRaw("count(cc.id) filter (where cc.status = 'published' and cc.price > 0) > 0"))
->when($request->program === 'pending', fn ($q) => $q->havingRaw("count(cc.id) filter (where cc.status = 'pending_review') > 0"))
            ->groupBy('c.id')
            ->select(
                'c.id', 'c.name', 'c.name_en', 'c.city', 'c.email', 'c.phone', 'c.logo_path', 'c.status', 'c.license_number',
                DB::raw("count(cc.id) filter (where cc.status = 'published' and (cc.price is null or cc.price = 0)) as free_count"),
                DB::raw("count(cc.id) filter (where cc.status = 'published' and cc.price > 0) as paid_count"),
                DB::raw("count(cc.id) filter (where cc.status = 'pending_review') as pending_count"),
                DB::raw("count(cc.id) as courses_count")
            )
            ->orderByDesc('c.created_at')
            ->simplePaginate(15)
            ->withQueryString();

        return view('admin.admin-centers', compact('stats', 'coursesStats', 'centers'));
    }

    /** اعتماد مركز جديد (pending → active) */
    public function approveCenter(int $center): RedirectResponse
    {
        DB::table('centers')->where('id', $center)->where('status', 'pending')
            ->update(['status' => 'active', 'updated_at' => now()]);

        return back()->with('status', 'تم اعتماد المركز.');
    }

    /** إيقاف مركز (active → suspended) */
    public function suspend(int $center): RedirectResponse
    {
        DB::table('centers')->where('id', $center)->where('status', 'active')
            ->update(['status' => 'suspended', 'updated_at' => now()]);

        return back()->with('status', 'تم إيقاف المركز.');
    }

    /** إعادة تفعيل (suspended → active) */
    public function activate(int $center): RedirectResponse
    {
        DB::table('centers')->where('id', $center)->where('status', 'suspended')
            ->update(['status' => 'active', 'updated_at' => now()]);

        return back()->with('status', 'تم تفعيل المركز.');
    }

    /** دورات بانتظار موافقة الأدمن */
    public function pendingCourses()
    {
        $courses = DB::table('center_courses as cc')
            ->join('centers as c', 'c.id', '=', 'cc.center_id')
            ->where('cc.status', 'pending_review')
            ->select('cc.*', 'c.name as center_name', 'c.status as center_status')
            ->orderBy('cc.updated_at')
            ->simplePaginate(20);

        return view('admin.courses-review', compact('courses'));
    }

    /** موافقة ← تظهر للطلاب (فقط إذا مركزها active) */
    public function approve(int $course): RedirectResponse
    {
        $updated = DB::table('center_courses')
            ->where('id', $course)
            ->where('status', 'pending_review')
            ->whereIn('center_id', DB::table('centers')->where('status', 'active')->select('id'))
            ->update([
                'status'       => 'published',
                'published_at' => now(),
                'updated_at'   => now(),
            ]);

        return back()->with('status', $updated
            ? 'تم نشر الدورة.'
            : 'تعذّر النشر: تأكد أن مركز الدورة معتمد (active).');
    }

    /** رفض ← ترجع مسودة للمركز */
    public function reject(Request $request, int $course): RedirectResponse
    {
        $request->validate(['reason' => 'required|string|max:500']);

        DB::table('center_courses')
            ->where('id', $course)
            ->where('status', 'pending_review')
            ->update([
                'status'     => 'draft',
                'updated_at' => now(),
            ]);

        return back()->with('status', 'تم رفض الدورة وإعادتها للمركز.');
    }


    /** صفحة تفاصيل مركز: بياناته + دوراته + الأعداد */
public function show(int $center)
{
    $centerRow = DB::table('centers')->where('id', $center)->first();
    abort_if(! $centerRow, 404);

    // أعداد الدورات حسب الحالة (استعلام واحد)
    $courseStats = DB::table('center_courses')
        ->where('center_id', $center)
        ->selectRaw("
            count(*) as total,
            count(*) filter (where status = 'published') as published,
            count(*) filter (where status = 'pending_review') as pending,
            count(*) filter (where status = 'draft') as draft,
            count(*) filter (where status = 'archived') as archived
        ")->first();

    // عدد الطلاب المسجلين (تسجيلات + طلاب مميزين)
$studentStats = DB::table('center_enrollments as e')
    ->join('center_courses as c', 'c.id', '=', 'e.center_course_id')
    ->where('c.center_id', $center)
    ->selectRaw('count(*) as enrollments, count(distinct e.center_student_id) as students')
    ->first();
    // دورات المركز مع عدد المسجلين بكل دورة
    $courses = DB::table('center_courses as c')
        ->leftJoin('center_enrollments as e', 'e.center_course_id', '=', 'c.id')
        ->where('c.center_id', $center)
        ->groupBy('c.id')
        ->select(
            'c.id', 'c.title', 'c.category', 'c.level', 'c.price', 'c.currency',
            'c.status', 'c.published_at', 'c.updated_at',
            DB::raw('count(e.id) as enrollment_count')
        )
        ->orderByRaw("case c.status when 'pending_review' then 0 when 'published' then 1 when 'draft' then 2 else 3 end")
        ->orderByDesc('c.updated_at')
        ->get();




        // الطلاب المسجلون بدورات المركز (كل تسجيل = صف: طالب + دورة)
$enrolledStudents = DB::table('center_enrollments as e')
    ->join('center_courses as c', 'c.id', '=', 'e.center_course_id')
    ->join('center_students as s', 's.id', '=', 'e.center_student_id')
    ->where('c.center_id', $center)
    ->select(
        'e.id as enrollment_id', 'e.status as enrollment_status', 'e.enrolled_at', 'e.completed_at', 'e.final_grade',
        's.id as student_id', 's.name as student_name', 's.email as student_email', 's.phone as student_phone',
        's.student_number', 's.progress_percentage',
        'c.id as course_id', 'c.title as course_title'
    )
    ->orderByDesc('e.enrolled_at')
    ->limit(200)
    ->get();








    // حسابات المركز (المالك + الفريق)
$centerAdmins = DB::table('users as u')
    ->leftJoin('organization_members as m', function ($j) use ($center) {
        $j->on('m.user_id', '=', 'u.id')
          ->where('m.organization_type', 'center')
          ->where('m.organization_id', $center);
    })
    ->where('u.center_id', $center)
    ->select('u.id', 'u.name', 'u.email', 'u.role as account_role', 'u.created_at',
             'm.center_role', 'm.status as member_status')
    ->orderBy('u.created_at')
    ->get();



// ورشات المركز + عدد المسجلين
$workshops = DB::table('workshops as w')
    ->leftJoin('workshop_registrations as r', function ($j) {
        $j->on('r.workshop_id', '=', 'w.id')->where('r.status', 'registered');
    })
    ->where('w.center_id', $center)
    ->groupBy('w.id')
    ->select('w.*', DB::raw('count(r.id) as registered_count'))
    ->orderByRaw("case w.status when 'pending_review' then 0 when 'published' then 1 when 'draft' then 2 else 3 end")
    ->orderByDesc('w.starts_at')
    ->get();



return view('admin.admin-center-show', [
    'center'           => $centerRow,
    'courseStats'      => $courseStats,
    'studentStats'     => $studentStats,
    'courses'          => $courses,
    'enrolledStudents' => $enrolledStudents,
    'centerAdmins'     => $centerAdmins,
    'workshops'        => $workshops,   
]);

}




private const CENTER_ROLES = ['owner', 'admin', 'manager', 'editor', 'viewer'];

/** تغيير دور عضو بالمركز */
public function updateMemberRole(Request $request, int $center, int $user): RedirectResponse
{
    $data = $request->validate(['center_role' => 'required|in:' . implode(',', self::CENTER_ROLES)]);

    $member = DB::table('organization_members')
        ->where('organization_type', 'center')
        ->where('organization_id', $center)
        ->where('user_id', $user)
        ->first();

    if (! $member) {
       return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
    ->withErrors(['member' => '...نفس الرسالة...']);
    }

    // منع تخفيض آخر مالك/مدير فعّال
    $isTopRole = in_array($member->center_role, ['owner', 'admin'], true);
    $newIsTop  = in_array($data['center_role'], ['owner', 'admin'], true);

    if ($member->status === 'active' && $isTopRole && ! $newIsTop && $this->activeTopCount($center) <= 1) {
return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
    ->withErrors(['member' => '...نفس الرسالة...']);    }

    DB::table('organization_members')->where('id', $member->id)
        ->update(['center_role' => $data['center_role'], 'updated_at' => now()]);

   return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
    ->with('status', 'تم تحديث حالة العضو.');
}

/** تفعيل / إيقاف عضو */
public function toggleMember(int $center, int $user): RedirectResponse
{
    $member = DB::table('organization_members')
        ->where('organization_type', 'center')
        ->where('organization_id', $center)
        ->where('user_id', $user)
        ->first();

    if (! $member) {
       return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
    ->withErrors(['member' => '...نفس الرسالة...']);
    }

    $isTopRole = in_array($member->center_role, ['owner', 'admin'], true);

    if ($member->status === 'active' && $isTopRole && $this->activeTopCount($center) <= 1) {
        return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
            ->withErrors(['member' => '...نفس الرسالة...']);
    }

    DB::table('organization_members')->where('id', $member->id)->update([
        'status'     => $member->status === 'active' ? 'inactive' : 'active',
        'updated_at' => now(),
    ]);
return redirect()->to(route('admin.admin-centers.show', $center) . '#admins')
    ->with('status', 'تم تعديل دور العضو.');
}

private function activeTopCount(int $center): int
{
    return DB::table('organization_members')
        ->where('organization_type', 'center')
        ->where('organization_id', $center)
        ->whereIn('center_role', ['owner', 'admin'])
        ->where('status', 'active')
        ->count();
}















/** موافقة على ورشة ← تُنشر */
public function approveWorkshop(int $workshop): RedirectResponse
{
    $updated = DB::table('workshops')
        ->where('id', $workshop)
        ->whereIn('status', ['pending_review', 'draft', 'cancelled'])
        ->whereIn('center_id', DB::table('centers')->where('status', 'active')->select('id'))
        ->update([
            'status'       => 'published',
            'published_at' => now(),
            'updated_at'   => now(),
        ]);

    return back()->with('status', $updated
        ? 'تم نشر الورشة.'
        : 'تعذّر النشر: تأكد أن مركز الورشة معتمد (active).');
}

/** رفض ← ترجع مسودة */
public function rejectWorkshop(int $workshop): RedirectResponse
{
    DB::table('workshops')
        ->where('id', $workshop)
        ->where('status', 'pending_review')
        ->update(['status' => 'draft', 'updated_at' => now()]);

    return back()->with('status', 'تم رفض الورشة وإعادتها للمركز.');
}
/** إلغاء ورشة منشورة */
public function cancelWorkshop(int $workshop): RedirectResponse
{
    DB::table('workshops')
        ->where('id', $workshop)
        ->whereIn('status', ['published', 'pending_review'])
        ->update(['status' => 'cancelled', 'updated_at' => now()]);

    return back()->with('status', 'تم إلغاء الورشة.');
}
}
