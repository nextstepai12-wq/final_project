<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Major;
use App\Models\StudentProfile;

class StudentsController extends Controller
{
    use ResolvesInstitution;

    public function __invoke()
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        $faculties = $this->facultiesFor($university);
        $deanships = $this->deanshipsFor($university);

        // التخصصات مجمّعة حسب العمادة: { deanship_id: [{id, title}] }
        $majorsByDeanship = Major::whereIn('deanship_id', $deanships->pluck('id'))
            ->get(['id', 'deanship_id', 'title'])
            ->groupBy('deanship_id')
            ->map(fn ($group) => $group
                ->map(fn ($m) => ['id' => $m->id, 'title' => $m->title])
                ->values());

        $students = StudentProfile::where('current_university_id', $university->id)
            ->with([
                'user:id,name',
                'currentMajor' => fn ($query) => $query
                    ->whereHas('deanship', fn ($deanship) => $deanship->where('university_id', $university->id))
                    ->select('id', 'title', 'deanship_id'),
            ])
            ->get()
            ->map(fn ($s) => [
                'id'           => $s->id,
                'name'         => $s->user->name ?? '-',
                'universityId' => $s->user_id, // بديل مؤقت لحد ما يصير عمود student_number
                'majorId'      => $s->currentMajor->id ?? null,
                'major'        => $s->currentMajor->title ?? '-',
                'deanshipId'   => $s->currentMajor->deanship_id ?? null,
                'level'        => $s->academic_level ?? '-',
                'gpa'          => $s->gpa !== null ? (float) $s->gpa : 0,
                'enrolled'     => $s->created_at->format('Y-m-d'),
            ])
            ->values();

        return view('university.students', [
            'collegesJson'  => $faculties,
            'deanshipsJson' => $deanships,
            'majorsJson'    => $majorsByDeanship,
            'studentsJson'  => $students,
            'isUniversity'  => $isUniversity,
            'isCollege'     => $isCollege,
        ]);
    }
}
