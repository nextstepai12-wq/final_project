<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;


class UniversitydashboardController extends Controller
{
    use ResolvesInstitution;

   public function dashboard()
    {
        return redirect()->route('university.overview');
    }


public function overview()
{
    [$university] = $this->institution();

    // نطاقات التاريخ للمقارنة (آخر 30 يوم مقابل الـ 30 يوم يلي قبلها)
    $now          = \Carbon\Carbon::now();
    $currentFrom  = $now->copy()->subDays(30);
    $previousFrom = $now->copy()->subDays(60);
    $previousTo   = $currentFrom;

    // IDs العمادات التابعة لهاي الجامعة
    $deanshipIds = \App\Models\Deanship::where('university_id', $university->id)->pluck('id');

    // IDs العمادات "النشطة" بس (لبطاقة البرامج الأكاديمية)
    $activeDeanshipIds = \App\Models\Deanship::where('university_id', $university->id)
        ->where('status', 'active')
        ->pluck('id');

    // IDs كل التخصصات التابعة لهاي الجامعة
    $majorIds = \App\Models\Major::whereIn('deanship_id', $deanshipIds)->pluck('id');
    $studentUserIds = \App\Models\StudentProfile::where('current_university_id', $university->id)
        ->select('user_id');
    $recs = fn () => \App\Models\RecommendationResult::whereIn('user_id', $studentUserIds)
        ->whereIn('major_id', $majorIds);

    // 1) طلاب مرشّحون لجامعتكم
    $candidatesTotal    = $recs()->distinct('user_id')->count('user_id');
    $candidatesCurrent  = $recs()->where('created_at', '>=', $currentFrom)->distinct('user_id')->count('user_id');
    $candidatesPrevious = $recs()->whereBetween('created_at', [$previousFrom, $previousTo])->distinct('user_id')->count('user_id');
    $candidatesTrend = $this->calcTrend($candidatesCurrent, $candidatesPrevious);

    // 2) متوسط نسبة التوافق
    $avgMatchTotal = $recs()->avg('match_percentage');
    $avgMatchCurrent = $recs()
        ->where('created_at', '>=', $currentFrom)->avg('match_percentage');
    $avgMatchPrevious = $recs()
        ->whereBetween('created_at', [$previousFrom, $previousTo])->avg('match_percentage');
    $avgMatchTrend = $this->calcTrend($avgMatchCurrent, $avgMatchPrevious);

    // 3) البرامج الأكاديمية النشطة
    $activeProgramsTotal    = \App\Models\Major::whereIn('deanship_id', $activeDeanshipIds)->count();
    $activeProgramsCurrent  = \App\Models\Major::whereIn('deanship_id', $activeDeanshipIds)
        ->where('created_at', '>=', $currentFrom)->count();
    $activeProgramsPrevious = \App\Models\Major::whereIn('deanship_id', $activeDeanshipIds)
        ->whereBetween('created_at', [$previousFrom, $previousTo])->count();
    $activeProgramsTrend = $this->calcTrend($activeProgramsCurrent, $activeProgramsPrevious);

    // 4) إجمالي الطلاب المسجّلين
    $enrolledBase = \App\Models\StudentProfile::where('current_university_id', $university->id)
        ->where('student_type', 'university_student');
    $enrolledTotal    = (clone $enrolledBase)->count();
    $enrolledCurrent  = (clone $enrolledBase)->where('created_at', '>=', $currentFrom)->count();
    $enrolledPrevious = (clone $enrolledBase)->whereBetween('created_at', [$previousFrom, $previousTo])->count();
    $enrolledTrend = $this->calcTrend($enrolledCurrent, $enrolledPrevious);

    // 5) أعلى 3 تخصصات إقبالاً
    $topMajorsRaw = $recs()
        ->select('major_id', \Illuminate\Support\Facades\DB::raw('count(distinct user_id) as total'))
        ->groupBy('major_id')
        ->orderByDesc('total')
        ->limit(3)
        ->with('major:id,title')
        ->get();

    $topMajors = $topMajorsRaw->map(function ($row, $index) use ($currentFrom, $previousFrom, $previousTo, $recs) {
        $base = $recs()->where('major_id', $row->major_id);
        $current = (clone $base)->where('created_at', '>=', $currentFrom)->distinct('user_id')->count('user_id');
        $previous = (clone $base)->whereBetween('created_at', [$previousFrom, $previousTo])->distinct('user_id')->count('user_id');

        return [
            'rank'  => $index + 1,
            'name'  => $row->major->title ?? '-',
            'total' => $row->total,
            'trend' => $this->calcTrend($current, $previous),
        ];
    });

    return view('university.overview', [
        'stats' => [
            'candidates'       => ['value' => $candidatesTotal, 'trend' => $candidatesTrend],
            'avgMatch'         => ['value' => round($avgMatchTotal ?? 0, 1), 'trend' => $avgMatchTrend],
            'activePrograms'   => ['value' => $activeProgramsTotal, 'trend' => $activeProgramsTrend],
            'enrolledStudents' => ['value' => $enrolledTotal, 'trend' => $enrolledTrend],
        ],
        'topMajors' => $topMajors,
    ]);
}

private function calcTrend($current, $previous): string
{
    $current  = (float) $current;
    $previous = (float) $previous;

    if ($previous == 0) {
        return $current > 0 ? '+100%' : '0%';
    }

    $change  = (($current - $previous) / $previous) * 100;
    $rounded = round($change);

    if ($rounded == 0) {
        return '0%';
    }

    return ($rounded > 0 ? '+' : '') . $rounded . '%';
}

    /**
     * "/university/students" — صفحة إدارة الطلاب.
     * (المحتوى منقول من ملف dashboard.blade.php القديم اللي كان
     * فيه هالصفحة بالغلط).
     */


    /*
    الطلاب


    */



    public function students()
{
        [$university] = $this->institution();

        $faculties = $this->facultiesFor($university);

        // تشمل العمادات التابعة للكليات والعمادات العامة بلا كلية
        $deanships = $this->deanshipsFor($university)
            ->map(fn ($d) => ['id' => $d['id'], 'collegeId' => $d['college_id'], 'name' => $d['name']])
        ->values();

    // التخصصات مجمّعة حسب العمادة: { deanship_id: [{id, title}] }
    $majorsByDeanship = \App\Models\Major::whereIn('deanship_id', $deanships->pluck('id'))
        ->get(['id', 'deanship_id', 'title'])
        ->groupBy('deanship_id')
        ->map(fn ($group) => $group->map(fn ($m) => ['id' => $m->id, 'title' => $m->title])->values());

    // الطلاب الجامعيين التابعين لهاي الجامعة بس
    $students = \App\Models\StudentProfile::where('current_university_id', $university->id)
        ->where('student_type', 'university_student')
        ->with([
            'user:id,name',
            'currentMajor' => fn ($query) => $query
                ->whereHas('deanship', fn ($deanship) => $deanship->where('university_id', $university->id))
                ->select('id', 'title', 'deanship_id'),
        ])
        ->get()
        ->map(function ($s) {
            return [
                'id'           => $s->id,
                'name'         => $s->user->name ?? '-',
                'universityId' => $s->user_id, // بديل مؤقت لحد ما يصير عمود student_number حقيقي
                'majorId'      => $s->currentMajor->id ?? null,
                'major'        => $s->currentMajor->title ?? '-',
                'deanshipId'   => $s->currentMajor->deanship_id ?? null,
                'level'        => $s->academic_level ?? '-',
                'gpa'          => $s->gpa !== null ? (float) $s->gpa : 0,
                'enrolled'     => $s->created_at->format('Y-m-d'),
            ];
        })
        ->values();

    return view('university.students', [
        'collegesJson'  => $faculties,
        'deanshipsJson' => $deanships,
        'majorsJson'    => $majorsByDeanship,
        'studentsJson'  => $students,
    ]);
}
}
