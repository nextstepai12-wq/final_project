<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\WorkshopPhase;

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
        // 1) جلب بيانات الدورة قبل التحديث لمعرفة صاحب المركز
        $c = DB::table('center_courses')->where('id', $course)->first();

        // 2) تحديث حالة الدورة إلى منشورة
        $updated = DB::table('center_courses')
            ->where('id', $course)
            ->where('status', 'pending_review')
            ->whereIn('center_id', DB::table('centers')->where('status', 'active')->select('id'))
            ->update([
                'status'       => 'published',
                'published_at' => now(),
                'updated_at'   => now(),
            ]);

        // 3) إرسال إشعار فوري لأدمن المركز بنجاح نشر الدورة
        if ($updated && $c && !empty($c->created_by)) {
            \App\Models\UserNotification::notify(
                $c->created_by,
                'center',
                'تهانينا! تمت الموافقة على نشر دورتك 🚀',
                'تمت مراجعة دورة «' . $c->title . '» وهي الآن معتمدة ومتاحة للطلاب في الصفحة العامة والتوصيات.',
                url('/center/courses')
            );
        }

        return back()->with('status', $updated
            ? 'تم نشر الدورة واعتمادها بنجاح.'
            : 'تعذّر النشر: الدورة ليست قيد المراجعة أو المركز غير معتمد.');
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
        ->where('status', 'pending_review')   // فقط
        ->whereIn('center_id', DB::table('centers')->where('status', 'active')->select('id'))
        ->update([
            'status' => 'published', 'published_at' => now(),
            'rejection_reason' => null, 'updated_at' => now(),
        ]);

        

    return back()->with('status', $updated ? 'تم نشر الورشة.' : 'تعذّر النشر: الورشة ليست قيد المراجعة أو المركز غير معتمد.');
}



/** رفض ← ترجع مسودة */
public function rejectWorkshop(Request $request, int $workshop): RedirectResponse
{
    $data = $request->validate(['reason' => 'required|string|max:500']);

    DB::table('workshops')->where('id', $workshop)->where('status', 'pending_review')
        ->update([
            'status' => 'draft',
            'rejection_reason' => $data['reason'],
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
            'updated_at' => now(),
        ]);

    return back()->with('status', 'تم رفض الورشة وإعادتها للمركز.');
}



/** إلغاء ورشة منشورة */
/** إلغاء ورشة (منشورة أو قيد المراجعة) بسبب */
public function cancelWorkshop(Request $request, int $workshop): RedirectResponse
{
    $data = $request->validate(['reason' => 'required|string|max:500']);

    $updated = DB::table('workshops')
        ->where('id', $workshop)
        ->whereIn('status', ['published', 'pending_review'])
        ->update([
            'status'              => 'cancelled',
            'cancelled_by_type'   => 'admin',
            'cancellation_reason' => $data['reason'],
            'cancelled_at'        => now(),
            'updated_at'          => now(),
        ]);

    return back()->with('status', $updated ? 'تم إلغاء الورشة.' : 'تعذّر الإلغاء: حالة الورشة لا تسمح.');
}







/** إعادة تفعيل ورشة ملغاة (من المركز أو الأدمن) ← ترجع للمراجعة */
public function reactivateWorkshop(int $workshop): RedirectResponse
{
    $updated = DB::table('workshops')
        ->where('id', $workshop)
        ->where('status', 'cancelled')
        ->whereIn('center_id', DB::table('centers')->where('status', 'active')->select('id'))
        ->update([
            'status'              => 'pending_review',
            'cancelled_by_type'   => null,
            'cancellation_reason' => null,
            'cancelled_at'        => null,
            'updated_at'          => now(),
        ]);

    return back()->with('status', $updated
        ? 'تمت إعادة تفعيل الورشة وهي الآن قيد المراجعة.'
        : 'تعذّر التفعيل: الورشة ليست ملغاة أو المركز غير معتمد.');
}










/** إضافة رابط تسجيل يوتيوب لورشة منتهية ← تصير "ورشة مسجلة" (تبقى published) */
public function attachRecording(Request $request, int $workshop): RedirectResponse
{
    $data = $request->validate(['youtube' => ['required', 'string', 'max:200']]);

    $raw = trim($data['youtube']);
    if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $raw, $m)) {
        $id = $m[1];
    } elseif (preg_match('/^[A-Za-z0-9_-]{11}$/', $raw)) {
        $id = $raw;
    } else {
        return back()->withErrors(['youtube' => 'رابط يوتيوب غير صالح.']);
    }

    $w = DB::table('workshops')->where('id', $workshop)->where('status', 'published')->first();
    abort_if(! $w, 404);

    if (WorkshopPhase::of($w) !== 'ended') {
        return back()->with('error', 'لا يمكن إضافة التسجيل قبل انتهاء الورشة.');
    }

    // جلب جميع الطلاب المسجلين بالورشة وإرسال إشعار جماعي لهم
$attendeeIds = DB::table('workshop_registrations')
    ->where('workshop_id', $w->id)
    ->where('status', 'registered')
    ->pluck('user_id');

\App\Models\UserNotification::notifyMany(
    $attendeeIds,
    'workshop',
    'تم رفع تسجيل ورشة: ' . $w->title . ' 🎥',
    'أصبح بإمكانك الآن مشاهدة التسجيل الكامل للورشة عبر يوتيوب مباشرة.',
    url('/workshops/' . $w->id)
);

    DB::table('workshops')->where('id', $w->id)
        ->update(['youtube_id' => $id, 'updated_at' => now()]);

    return back()->with('status', 'تمت إضافة التسجيل، الورشة الآن تظهر كورشة مسجلة.');
}




/** حذف رابط التسجيل (اختياري) */
public function removeRecording(int $workshop): RedirectResponse
{
    DB::table('workshops')->where('id', $workshop)
        ->update(['youtube_id' => null, 'updated_at' => now()]);

    return back()->with('status', 'تم حذف رابط التسجيل.');
}







 /** صفحة عرض وإدارة جميع ورشات العمل بالمنصة */
    public function allWorkshops(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');
        $query = DB::table('workshops as w')
            ->leftJoin('centers as c', 'c.id', '=', 'w.center_id')
            ->select([
                'w.*',
                'c.name as center_name'
            ])
            ->orderByDesc('w.created_at');
        if ($status !== 'all') {
            $query->where('w.status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('w.title', 'like', "%{$search}%")
                  ->orWhere('c.name', 'like', "%{$search}%");
            });
        }
        $workshops = $query->paginate(20)->withQueryString();
        $counts = [
            'all'       => DB::table('workshops')->count(),
            'published' => DB::table('workshops')->where('status', 'published')->count(),
            'pending'   => DB::table('workshops')->where('status', 'pending_review')->count(),
            'cancelled' => DB::table('workshops')->where('status', 'cancelled')->count(),
        ];
        return view('admin.admin-workshops', compact('workshops', 'counts', 'status', 'search'));
    }
    /** صفحة عرض وإدارة جميع الدورات التدريبية بالمنصة */
    public function allCourses(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');
        $query = DB::table('center_courses as c')
            ->join('centers as ct', 'ct.id', '=', 'c.center_id')
            ->select([
                'c.*',
                'ct.name as center_name'
            ])
            ->orderByDesc('c.created_at');
        if ($status !== 'all') {
            $query->where('c.status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('c.title', 'like', "%{$search}%")
                  ->orWhere('ct.name', 'like', "%{$search}%");
            });
        }
        $courses = $query->paginate(20)->withQueryString();
        $counts = [
            'all'       => DB::table('center_courses')->count(),
            'published' => DB::table('center_courses')->where('status', 'published')->count(),
            'pending'   => DB::table('center_courses')->where('status', 'pending_review')->count(),
            'draft'     => DB::table('center_courses')->where('status', 'draft')->count(),
        ];
        return view('admin.admin-courses', compact('courses', 'counts', 'status', 'search'));
    } 
}
