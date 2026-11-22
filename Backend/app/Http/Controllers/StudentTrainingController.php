<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StudentTrainingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ---------- الدورات ----------
        $courses = DB::table('center_enrollments as e')
            ->join('center_students as s', 's.id', '=', 'e.center_student_id')
            ->join('center_courses as c', 'c.id', '=', 'e.center_course_id')
            ->join('centers as ct', 'ct.id', '=', 'c.center_id')
            ->leftJoin('users as i', 'i.id', '=', 'c.created_by')
            ->where(function ($q) use ($user) {
                $q->where('s.user_id', $user->id)      // عدّل إن لم يوجد العمود
                  ->orWhere('s.email', $user->email);
            })
            ->select(
                'e.id as enrollment_id', 'e.status as enrollment_status',
                'e.enrolled_at', 'e.completed_at', 'e.final_grade',
                's.progress_percentage',
                'c.id as course_id', 'c.title', 'c.duration', 'c.duration_unit', 'c.ends_at', 'c.center_id',
                'ct.name as center_name',
                'i.name as instructor_name'
            )
            ->orderByDesc('e.enrolled_at')
            ->get()
            ->map(function ($c) {
                $c->is_completed = $c->enrollment_status === 'completed' || ! empty($c->completed_at);
                $c->progress     = $c->is_completed ? 100 : (int) ($c->progress_percentage ?? 0);
                $c->unit_label   = ['hours'=>'ساعة','days'=>'يوم','weeks'=>'أسبوع','months'=>'شهر'][$c->duration_unit] ?? $c->duration_unit;
                $c->ends_label   = $c->ends_at ? Carbon::parse($c->ends_at)->locale('ar')->translatedFormat('j F Y') : null;
                $c->done_label   = $c->completed_at ? Carbon::parse($c->completed_at)->locale('ar')->translatedFormat('j F Y') : null;
                return $c;
            });

        // ---------- الورشات ----------
        $modes = ['onsite' => 'حضوري', 'online' => 'أونلاين', 'hybrid' => 'هجين'];

        $workshops = DB::table('workshop_registrations as r')
            ->join('workshops as w', 'w.id', '=', 'r.workshop_id')
            ->leftJoin('centers as c', 'c.id', '=', 'w.center_id')
            ->where('r.user_id', $user->id)
            ->where('r.status', 'registered')
            ->select('w.*', 'r.id as reg_id', DB::raw("coalesce(c.name, 'منصة NextStep') as organizer_name"))
            ->orderByDesc('w.starts_at')
            ->get()
            ->map(function ($w) use ($modes) {
                $start = $w->starts_at ? Carbon::parse($w->starts_at)->locale('ar') : null;
                $w->is_upcoming = (bool) ($start && $start->isFuture());
                $w->date_label  = $start ? $start->translatedFormat('j F Y | h:i A') : '';
                $w->mode_label  = $modes[$w->delivery_mode] ?? '';
                $w->booking_code = 'BK-' . str_pad($w->reg_id, 5, '0', STR_PAD_LEFT);
                return $w;
            });



                    // ---------- الشهادات الصادرة للطالب ----------
        $certificates = DB::table('center_certificates as cert')
            ->join('center_enrollments as e', 'e.id', '=', 'cert.center_enrollment_id')
            ->join('center_students as s', 's.id', '=', 'e.center_student_id')
            ->join('center_courses as c', 'c.id', '=', 'e.center_course_id')
            ->join('centers as ct', 'ct.id', '=', 'c.center_id')
            ->where('s.user_id', $user->id)
            ->where('cert.status', 'approved')
            ->select(
                'cert.id as cert_id', 'cert.certificate_number', 'cert.issued_at',
                'c.title as course_title', 'ct.name as center_name', 'ct.logo_path as center_logo'
            )
            ->orderByDesc('cert.issued_at')
            ->get();

        return view('student.training', [
            'activeCourses'    => $courses->where('is_completed', false)->values(),
            'doneCourses'      => $courses->where('is_completed', true)->values(),
            'upcomingWorkshops'=> $workshops->where('is_upcoming', true)->reverse()->values(),
            'pastWorkshops'    => $workshops->where('is_upcoming', false)->values(),
            'certificates'     => $certificates,
        ]);
    }


}