<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudyPlanDataController extends Controller
{
    public function show(Request $request, int $major)
    {
        $plan = DB::table('study_plans')
            ->where('major_id', $major)
            ->where('status', 'confirmed')
            ->where('is_current', true)
            ->when($request->filled('university_id'), fn ($q) => $q->where('university_id', (int) $request->university_id))
            ->orderByDesc('id')
            ->first();

        if (!$plan) {
            return response()->json(['available' => false]);
        }

        $rows = DB::table('study_plan_courses')
            ->where('study_plan_id', $plan->id)
            ->orderBy('year_number')->orderBy('semester_number')->orderBy('order_index')
            ->get();

        $prereqs = DB::table('study_plan_course_prerequisites')
            ->whereIn('study_plan_course_id', $rows->pluck('id'))
            ->get()
            ->groupBy('study_plan_course_id')
            ->map(fn ($g) => $g->pluck('prerequisite_code')->filter()->values()->all());

        $courses = $rows->map(fn ($c) => [
            'code'     => $c->code,
            'name'     => $c->name_ar ?: $c->name_en,
            'hours'    => (int) ($c->credit_hours_override ?? $c->credit_hours ?? 0),
            'elective' => (bool) $c->is_elective,
            'type'     => $c->course_type,
            'year'     => (int) $c->year_number,
            'semester' => (int) $c->semester_number,
            'prereq'   => $prereqs->get($c->id, []),
        ])->values();

        return response()->json([
            'available'   => true,
            'total_hours' => $plan->total_credit_hours ?: $courses->sum('hours'),
            'courses'     => $courses,
        ]);
    }
}
