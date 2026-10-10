<?php

namespace App\Http\Controllers;

use App\Services\ProfilePayload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * كل الدوال ترجع JSON، وكل استعلام مقيّد بـ user_id = المستخدم الحالي.
 */
class StudentProfileDataController extends Controller
{
    private function uid(): int
    {
        return (int) Auth::id();
    }

    private function notFound(): JsonResponse
    {
        return response()->json(['success' => false, 'message' => 'العنصر غير موجود.'], 404);
    }

    private function ok(array $extra = []): JsonResponse
    {
        return response()->json(['success' => true] + $extra);
    }

    /* ============================ الخبرات ============================ */

    private function experienceData(Request $r): array
    {
        $d = $r->validate([
            'title'       => ['required', 'string', 'max:120'],
'type' => ['required', Rule::in(['full_time','part_time','internship','freelance','volunteer','training','other'])],            'company'     => ['required', 'string', 'max:120'],
            'start_date'  => ['required', 'date', 'before_or_equal:today'],
            'is_current'  => ['required', 'boolean'],
            'end_date'    => [Rule::requiredIf(fn () => !$r->boolean('is_current')), 'nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['required', 'string', 'max:600'],
        ]);

        $current = (bool) $d['is_current'];

        return [
            'job_title'       => $d['title'],
            'experience_type' => $d['type'] ?? null,
            'company_name'    => $d['company'],
            'start_date'      => $d['start_date'],
            'end_date'        => $current ? null : ($d['end_date'] ?? null),
            'is_current'      => $current,
            'description'     => $d['description'],
        ];
    }

    public function storeExperience(Request $r): JsonResponse
    {
        $data = $this->experienceData($r);

        $id = DB::table('student_experiences')->insertGetId($data + [
            'user_id'    => $this->uid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $row = DB::table('student_experiences')->where('id', $id)->first();

        return $this->ok(['item' => ProfilePayload::experience($row)]);
    }

    public function updateExperience(Request $r, int $id): JsonResponse
    {
        $q = DB::table('student_experiences')->where('id', $id)->where('user_id', $this->uid());
        if (!$q->exists()) return $this->notFound();

        $q->update($this->experienceData($r) + ['updated_at' => now()]);

        $row = DB::table('student_experiences')->where('id', $id)->first();

        return $this->ok(['item' => ProfilePayload::experience($row)]);
    }

    public function destroyExperience(int $id): JsonResponse
    {
        $n = DB::table('student_experiences')->where('id', $id)->where('user_id', $this->uid())->delete();

        return $n ? $this->ok() : $this->notFound();
    }

    /* ============================ المشاريع ============================ */

    /** يطابق التقنيات مع جدول skills؛ المفقود يُنشأ فقط إن نجح الإدخال، وإلا يُرجع في skipped. */
    private function resolveSkillIds(array $names, array &$skipped): array
    {
        $ids = [];

        foreach (array_unique(array_filter(array_map('trim', $names))) as $name) {
            $lower = mb_strtolower($name);

            $row = DB::table('skills')->where(function ($q) use ($lower) {
                foreach (['name', 'name_en', 'name_ar'] as $col) {
                    if (Schema::hasColumn('skills', $col)) {
                        $q->orWhereRaw("LOWER({$col}) = ?", [$lower]);
                    }
                }
            })->first();

            if ($row) {
                $ids[] = $row->id;
                continue;
            }

            try {
                $insert = [];
                foreach (['name', 'name_en'] as $col) {
                    if (Schema::hasColumn('skills', $col)) $insert[$col] = $name;
                }
                foreach (['created_at', 'updated_at'] as $col) {
                    if (Schema::hasColumn('skills', $col)) $insert[$col] = now();
                }
                $ids[] = DB::table('skills')->insertGetId($insert);
            } catch (\Throwable $e) {
                report($e);
                $skipped[] = $name;
            }
        }

        return array_values(array_unique($ids));
    }

    public function storeProject(Request $r): JsonResponse
    {
        $d = $r->validate([
            'title'       => ['required', 'string', 'max:120'],
            'role'        => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:600'],
            'techs'       => ['nullable', 'array', 'max:20'],
            'techs.*'     => ['string', 'max:60'],
            'link'        => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $skipped  = [];
        $skillIds = $this->resolveSkillIds($d['techs'] ?? [], $skipped); // خارج الـ transaction عمداً

        $id = DB::transaction(function () use ($d, $skillIds) {
            $projectId = DB::table('student_projects')->insertGetId([
                'user_id'     => $this->uid(),
                'title'       => $d['title'],
                'description' => $d['description'],
                'role'        => $d['role'] ?? null,
                'project_url' => $d['link'] ?? null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            foreach ($skillIds as $sid) {
                DB::table('student_project_skills')->insert([
                    'project_id' => $projectId,
                    'skill_id'   => $sid,
                    'created_at' => now(),
                ]);
            }

            return $projectId;
        });

        $row   = DB::table('student_projects')->where('id', $id)->first();
        $techs = ProfilePayload::techsFor([$id])[$id] ?? [];

        return $this->ok(['item' => ProfilePayload::project($row, $techs), 'skipped_techs' => $skipped]);
    }

    public function destroyProject(int $id): JsonResponse
    {
        $owned = DB::table('student_projects')->where('id', $id)->where('user_id', $this->uid())->exists();
        if (!$owned) return $this->notFound();

        DB::transaction(function () use ($id) {
            DB::table('student_project_skills')->where('project_id', $id)->delete();
            DB::table('student_projects')->where('id', $id)->where('user_id', $this->uid())->delete();
        });

        return $this->ok();
    }

    /* ============================ اللغات ============================ */

    public function storeLanguage(Request $r): JsonResponse
    {
        $d = $r->validate([
            'name'  => ['required', 'string', 'max:40'],
            'level' => ['required', 'string', 'max:40'],
        ]);

        $id = DB::table('student_languages')->insertGetId([
            'user_id'           => $this->uid(),
            'language'          => $d['name'],
            'proficiency_level' => $d['level'],
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return $this->ok(['item' => ProfilePayload::language(DB::table('student_languages')->where('id', $id)->first())]);
    }

    public function destroyLanguage(int $id): JsonResponse
    {
        $n = DB::table('student_languages')->where('id', $id)->where('user_id', $this->uid())->delete();

        return $n ? $this->ok() : $this->notFound();
    }

    /* ========================= تفضيلات العمل ========================= */

    public function updateWork(Request $r): JsonResponse
    {
        $d = $r->validate([
            'type'         => ['present', 'array'],
            'type.*'       => [Rule::in(ProfilePayload::WORK_KEYS)],
            'employment'   => ['present', 'array'],
            'employment.*' => [Rule::in(ProfilePayload::EMPLOYMENT_KEYS)],
        ]);

        $uid  = $this->uid();
        $emp  = array_values(array_unique($d['employment']));
        $vals = [
            'remote'          => in_array('remote', $d['type'], true),
            'hybrid'          => in_array('hybrid', $d['type'], true),
            'onsite'          => in_array('onsite', $d['type'], true),
            'employment_type' => $emp ? implode(',', $emp) : null,
            'updated_at'      => now(),
        ];

        $q = DB::table('student_work_preferences')->where('user_id', $uid);

        if ($q->exists()) {
            $q->update($vals);
        } else {
            DB::table('student_work_preferences')->insert($vals + [
                'user_id'             => $uid,
                'willing_to_relocate' => false,
                'created_at'          => now(),
            ]);
        }

        return $this->ok(['work' => ProfilePayload::work(DB::table('student_work_preferences')->where('user_id', $uid)->first())]);
    }

    /* ======================== المواقع المفضلة ======================== */

    public function storeLocation(Request $r): JsonResponse
    {
        $d = $r->validate([
            'country' => ['required', 'string', 'max:80'],
            'city'    => ['nullable', 'string', 'max:80'],
        ]);

        $uid      = $this->uid();
        $priority = (int) DB::table('student_preferred_locations')->where('user_id', $uid)->max('priority') + 1;

        $id = DB::table('student_preferred_locations')->insertGetId([
            'user_id'    => $uid,
            'country'    => $d['country'],
            'city'       => $d['city'] ?? null,
            'priority'   => $priority,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->ok(['item' => ProfilePayload::location(DB::table('student_preferred_locations')->where('id', $id)->first())]);
    }

    public function destroyLocation(int $id): JsonResponse
    {
        $n = DB::table('student_preferred_locations')->where('id', $id)->where('user_id', $this->uid())->delete();

        return $n ? $this->ok() : $this->notFound();
    }

    /* ======================== الأهداف المهنية ======================== */

    public function storeCareerGoal(Request $r): JsonResponse
    {
        $d    = $r->validate(['name' => ['required', 'string', 'max:120']]);
        $uid  = $this->uid();
        $norm = mb_strtolower(trim($d['name']));

        $role = DB::table('job_roles')
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereRaw('LOWER(name) = ?', [$norm])->orWhereRaw('LOWER(normalized_name) = ?', [$norm]))
            ->first();

        if (!$role) {
            throw ValidationException::withMessages(['name' => ['اختر مسمى وظيفياً من القائمة المقترحة.']]);
        }

        if (DB::table('student_career_goals')->where('user_id', $uid)->where('job_role_id', $role->id)->exists()) {
            throw ValidationException::withMessages(['name' => ['هذا الهدف مضاف مسبقاً.']]);
        }

        $priority = (int) DB::table('student_career_goals')->where('user_id', $uid)->max('priority') + 1;

        $id = DB::table('student_career_goals')->insertGetId([
            'user_id'     => $uid,
            'job_role_id' => $role->id,
            'priority'    => $priority,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return $this->ok(['item' => ['id' => $id, 'name' => $role->name]]);
    }

    public function destroyCareerGoal(int $id): JsonResponse
    {
        $n = DB::table('student_career_goals')->where('id', $id)->where('user_id', $this->uid())->delete();

        return $n ? $this->ok() : $this->notFound();
    }

    /* ======================== تفضيلات المنح ======================== */

    public function updateScholarship(Request $r): JsonResponse
    {
        $d = $r->validate([
            'degree'      => ['nullable', 'string', 'max:60'],
            'fields'      => ['present', 'array', 'max:30'],
            'fields.*'    => ['string', 'max:60'],
            'locations'   => ['present', 'array', 'max:30'],
            'locations.*' => ['string', 'max:60'],
        ]);

        $uid = $this->uid();

        DB::table('student_scholarship_goals')->updateOrInsert(
            ['user_id' => $uid],
            [
                'goals_text'         => json_encode(['degree' => $d['degree'] ?? '', 'locations' => array_values($d['locations'])], JSON_UNESCAPED_UNICODE),
                'research_interests' => json_encode(array_values($d['fields']), JSON_UNESCAPED_UNICODE),
                'updated_at'         => now(),
            ]
        );

        return $this->ok([
            'scholarship' => ProfilePayload::scholarship(DB::table('student_scholarship_goals')->where('user_id', $uid)->first()),
        ]);
    }
}
