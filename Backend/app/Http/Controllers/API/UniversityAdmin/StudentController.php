<?php

namespace App\Http\Controllers\API\UniversityAdmin;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * ==============================================================================
 * StudentController (Admin API)
 * ==============================================================================
 * الوظيفة: تزويد لوحة تحكم الإدارة بلستة الطلاب مع دعم الفلترة المتسلسلة
 * (كلية → عمادة → تخصص) + فترة زمنية + بحث + صفحات.
 *
 * ملاحظة مهمة (مؤقت):
 * - لا يوجد عمود "معرف جامعي" (student_number) بجدول student_profiles حاليًا،
 *   فبنستخدم مؤقتًا $student->id بدالها. لما يُضاف العمود، بدّلي السطر
 *   المُعلَّم بـ "TODO" تحت بالضبط.
 * - لا يوجد عمود "status" (نشط/خريج) حاليًا، فبنرجّع 'نشط' ثابتة للكل.
 *   لما يُضاف العمود، بدّلي القيمة الثابتة بـ $student->status.
 * ==============================================================================
 */
class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentProfile::with([
            'user:id,name,email',
            'currentMajor:id,title,faculty_id,deanship_id',
            'currentMajor.faculty:id,name',
            'currentMajor.deanship:id,name',
        ]);

        // ================== فلترة حسب الكلية/العمادة/التخصص ==================
        // أدق مستوى محدد هو اللي بيحكم الفلترة (زي منطق الفرونت بالضبط)
        if ($request->filled('major_id')) {
            $query->where('current_major_id', $request->major_id);
        } elseif ($request->filled('deanship_id')) {
            $query->whereHas('currentMajor', function ($q) use ($request) {
                $q->where('deanship_id', $request->deanship_id);
            });
        } elseif ($request->filled('faculty_id')) {
            $query->whereHas('currentMajor', function ($q) use ($request) {
                $q->where('faculty_id', $request->faculty_id);
            });
        }

        // ================== فلترة حسب الفترة الزمنية ==================
        if ($request->filled('range') && $request->range !== 'all') {
            $start = match ($request->range) {
                'week'  => Carbon::now()->subDays(7),
                'month' => Carbon::now()->subDays(30),
                'year'  => Carbon::now()->subYear(),
                default => null,
            };
            if ($start) {
                $query->where('created_at', '>=', $start);
            }
        }

        // ================== البحث بالاسم أو الإيميل ==================
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate($request->get('per_page', 10));

        // ================== تجهيز الشكل النهائي اللي الفرونت متوقعه ==================
        $data = $students->getCollection()->map(function ($student) {
            return [
                'id'           => $student->id,
                // TODO: بدّلي هاد السطر بـ $student->student_number لما يُضاف العمود
                'universityId' => (string) $student->id,
                'name'         => $student->user->name ?? '—',
                'major'        => $student->currentMajor->title ?? '—',
                'faculty'      => $student->currentMajor->faculty->name ?? null,
                'deanship'     => $student->currentMajor->deanship->name ?? null,
                'level'        => $student->academic_level ?? '—',
                'gpa'          => $student->gpa ?? 0,
                // TODO: بدّليها بـ $student->status لما يُضاف العمود
                'status'       => 'نشط',
                'enrolled'     => optional($student->created_at)->format('Y-m-d'),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => $data,
            'meta'   => [
                'current_page' => $students->currentPage(),
                'last_page'    => $students->lastPage(),
                'total'        => $students->total(),
            ],
        ]);
    }
}
