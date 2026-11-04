<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * يحوّل صفوف الجداول الموجودة (بدون أي جداول/أعمدة جديدة) إلى الشكل الذي تتوقعه واجهة البروفايل.
 */
class ProfilePayload
{
    public const WORK_KEYS       = ['remote', 'hybrid', 'onsite'];
    public const EMPLOYMENT_KEYS = ['full_time', 'internship', 'part_time'];

    public static function forUser(int $userId): array
    {
        $projects = DB::table('student_projects')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        $techs = self::techsFor($projects->pluck('id')->all());

        return [
            'experiences' => DB::table('student_experiences')
                ->where('user_id', $userId)
                ->orderByDesc('start_date')
                ->get()
                ->map(fn ($r) => self::experience($r))->values()->all(),

            'projects' => $projects
                ->map(fn ($r) => self::project($r, $techs[$r->id] ?? []))->values()->all(),

            'languages' => DB::table('student_languages')
                ->where('user_id', $userId)
                ->orderBy('id')
                ->get()
                ->map(fn ($r) => self::language($r))->values()->all(),

            'work' => self::work(
                DB::table('student_work_preferences')->where('user_id', $userId)->first()
            ),

            'locations' => DB::table('student_preferred_locations')
                ->where('user_id', $userId)
                ->orderBy('priority')
                ->get()
                ->map(fn ($r) => self::location($r))->values()->all(),

            'targets' => DB::table('student_career_goals')
                ->join('job_roles', 'student_career_goals.job_role_id', '=', 'job_roles.id')
                ->where('student_career_goals.user_id', $userId)
                ->orderBy('student_career_goals.priority')
                ->select('student_career_goals.id', 'job_roles.name')
                ->get()
                ->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])->values()->all(),

            'scholarship' => self::scholarship(
                DB::table('student_scholarship_goals')->where('user_id', $userId)->first()
            ),

            'jobRoles' => DB::table('job_roles')
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(500)
                ->pluck('name')->values()->all(),
        ];
    }

    public static function experience(object $r): array
    {
        $start   = $r->start_date ? Carbon::parse($r->start_date)->format('Y-m-d') : null;
        $end     = $r->end_date ? Carbon::parse($r->end_date)->format('Y-m-d') : null;
        $current = (bool) $r->is_current;

        return [
            'id'      => $r->id,
            'title'   => $r->job_title,
            'type'    => $r->experience_type,
            'company' => $r->company_name,
            'start'   => $start,
            'end'     => $end,
            'current' => $current,
            'period'  => trim(($start ?? '') . ' — ' . ($current ? 'حتى الآن' : ($end ?? ''))),
            'desc'    => $r->description,
        ];
    }

    public static function project(object $r, array $techs = []): array
    {
        return [
            'id'    => $r->id,
            'title' => $r->title,
            'role'  => $r->role,
            'desc'  => $r->description,
            'techs' => $techs,
            'link'  => $r->project_url ?: ($r->github_url ?? null) ?: ($r->demo_url ?? null),
        ];
    }

    public static function techsFor(array $projectIds): array
    {
        if (!$projectIds) {
            return [];
        }

        return DB::table('student_project_skills')
            ->join('skills', 'student_project_skills.skill_id', '=', 'skills.id')
            ->whereIn('student_project_skills.project_id', $projectIds)
            ->select('student_project_skills.project_id', 'skills.name', 'skills.name_ar', 'skills.name_en')
            ->get()
            ->groupBy('project_id')
            ->map(fn ($rows) => $rows->map(fn ($s) => $s->name ?: ($s->name_en ?: $s->name_ar))->filter()->values()->all())
            ->all();
    }

    public static function language(object $r): array
    {
        return [
            'id'    => $r->id,
            'name'  => $r->language,
            'level' => $r->proficiency_level,
            'pct'   => self::levelToPct($r->proficiency_level),
        ];
    }

    /** لا يوجد عمود نسبة في الجدول، فنشتق شريط التقدم من نص المستوى. */
    public static function levelToPct(?string $level): int
    {
        $l = mb_strtolower((string) $level);

        return match (true) {
            str_contains($l, 'native') || str_contains($l, 'أم') || str_contains($l, 'c2') => 100,
            str_contains($l, 'fluent') || str_contains($l, 'advanced') || str_contains($l, 'متقدم') || str_contains($l, 'ممتاز') || str_contains($l, 'c1') => 85,
            str_contains($l, 'upper') || str_contains($l, 'جيد جدا') || str_contains($l, 'جيد جداً') || str_contains($l, 'b2') => 70,
            str_contains($l, 'intermediate') || str_contains($l, 'متوسط') || str_contains($l, 'b1') => 55,
            str_contains($l, 'elementary') || str_contains($l, 'basic') || str_contains($l, 'beginner') || str_contains($l, 'مبتدئ') || str_contains($l, 'أساسي') || str_contains($l, 'a1') || str_contains($l, 'a2') => 30,
            default => 50,
        };
    }

    public static function work(?object $r): array
    {
        $type = [];
        if ($r) {
            if ($r->remote) $type[] = 'remote';
            if ($r->hybrid) $type[] = 'hybrid';
            if ($r->onsite) $type[] = 'onsite';
        }

        $employment = [];
        if ($r && $r->employment_type) {
            $employment = array_values(array_intersect(
                array_map('trim', explode(',', (string) $r->employment_type)),
                self::EMPLOYMENT_KEYS
            ));
        }

        return ['type' => $type, 'employment' => $employment];
    }

    public static function location(object $r): array
    {
        $name = $r->city ? ($r->city . '، ' . $r->country) : $r->country;

        return ['id' => $r->id, 'name' => $name];
    }

    public static function scholarship(?object $r): array
    {
        $decode = function ($v) {
            if (is_array($v)) return $v;
            $d = json_decode((string) $v, true);
            return is_array($d) ? $d : [];
        };

        $goals  = $r ? $decode($r->goals_text) : [];
        $fields = $r ? $decode($r->research_interests) : [];

        return [
            'degree'    => $goals['degree'] ?? '',
            'locations' => array_values($goals['locations'] ?? []),
            'fields'    => array_values($fields),
        ];
    }

    public static function fromData(
    $experiences,
    $projects,
    $languages,
    $workPreferences,
    $preferredLocations,
    $careerGoals,
    $scholarshipGoals,
    array $jobRoles
): array {
    $techs = [];
    foreach ($projects as $p) {
        $techs[$p->id] = $p->skills
            ->map(fn ($s) => $s->name ?: ($s->name_en ?: $s->name_ar))
            ->filter()->values()->all();
    }

    return [
        'experiences' => $experiences->map(fn ($r) => self::experience($r))->values()->all(),
        'projects'    => $projects->map(fn ($r) => self::project($r, $techs[$r->id] ?? []))->values()->all(),
        'languages'   => $languages->map(fn ($r) => self::language($r))->values()->all(),
        'work'        => self::work($workPreferences),
        'locations'   => $preferredLocations->map(fn ($r) => self::location($r))->values()->all(),
        'targets'     => $careerGoals
            ->filter(fn ($g) => $g->job_role_name !== null)   // كان inner join
            ->map(fn ($g) => ['id' => $g->id, 'name' => $g->job_role_name])
            ->values()->all(),
        'scholarship' => self::scholarship($scholarshipGoals),
        'jobRoles'    => $jobRoles,
    ];
}
}
