<?php

namespace App\Http\Controllers\University\Concerns;

use App\Models\Deanship;
use App\Models\Faculty;

trait ResolvesInstitution
{
    protected function institution(): array
    {
        $university = auth()->user()->university;
        abort_if(!$university, 403, 'لا توجد مؤسسة مرتبطة بهذا الحساب.');

        $isUniversity = Faculty::where('university_id', $university->id)->exists();

        return [$university, $isUniversity, !$isUniversity];
    }

    protected function institutionFlags(): array
    {
        [, $isUniversity, $isCollege] = $this->institution();

        return [
            'universityHasColleges' => $isUniversity,
            'isUniversity'          => $isUniversity,
            'isCollege'             => $isCollege,
        ];
    }

    /** الكليات بالشكل المطلوب للـ JS: [{id, name}] */
    protected function facultiesFor($university)
    {
        return Faculty::where('university_id', $university->id)
            ->get(['id', 'name'])
            ->map(fn ($f) => ['id' => $f->id, 'name' => $f->name])
            ->values();
    }

    /** العمادات بالشكل المطلوب للـ JS: [{id, college_id, name}] */
    protected function deanshipsFor($university)
    {
        return Deanship::where('university_id', $university->id)
            ->get(['id', 'faculty_id', 'name'])
            ->map(fn ($d) => [
                'id'         => $d->id,
                'college_id' => $d->faculty_id,
                'name'       => $d->name,
            ])
            ->values();
    }

    protected function calcTrend($current, $previous): string
    {
        $current  = (float) $current;
        $previous = (float) $previous;

        if ($previous == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $rounded = round((($current - $previous) / $previous) * 100);

        return $rounded == 0 ? '0%' : ($rounded > 0 ? '+' : '') . $rounded . '%';
    }
}
