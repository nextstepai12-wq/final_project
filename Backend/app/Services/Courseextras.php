<?php

namespace App\Services;

use App\Models\CenterCourseForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * كل ما يخص بيانات الدورة اللي بتنعرض للطالب:
 * التحقق، تنظيف القوائم والوحدات، وحفظ فورم التسجيل.
 * بتستخدمه CoursesController في الإنشاء والتعديل.
 */
class CourseExtras
{
    private const FIELD_TYPES = ['text', 'textarea', 'email', 'tel', 'number', 'select'];

    public static function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:191'],
            'category'         => ['nullable', 'string', 'max:120'],
            'level'            => ['nullable', 'in:beginner,intermediate,advanced,all'],
            'instructor_name'  => ['nullable', 'string', 'max:120'],
            'description'      => ['nullable', 'string', 'max:5000'],
            'delivery_mode'    => ['nullable', 'in:online,onsite,hybrid'],
            'duration'         => ['nullable', 'integer', 'min:1'],
            'duration_unit'    => ['nullable', 'in:hours,days,weeks,months'],
            'starts_at'        => ['nullable', 'date'],
            'ends_at'          => ['nullable', 'date', 'after_or_equal:starts_at'],
            'capacity'         => ['nullable', 'integer', 'min:1'],
            'price'            => ['nullable', 'numeric', 'min:0'],
            'currency'         => ['nullable', 'in:SAR,USD,EUR,ILS,JOD'],

            'learning_outcomes_json' => ['nullable', 'json'],
            'prerequisites_json'     => ['nullable', 'json'],
            'syllabus_json'          => ['nullable', 'json'],

            'reg_form_json'    => ['nullable', 'json'],
            'reg_form_active'  => ['nullable', 'boolean'],
            'reg_form_title'   => ['nullable', 'string', 'max:150'],
            'reg_form_intro'   => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** أعمدة جدول center_courses الجاهزة للحفظ (بس الموجود فعلاً بالجدول) */
    public static function columns(Request $request): array
    {
        $data = [
            'title'             => $request->input('title'),
            'category'          => $request->input('category'),
            'level'             => $request->input('level'),
            'instructor_name'   => $request->input('instructor_name'),
            'description'       => $request->input('description'),
            'delivery_mode'     => $request->input('delivery_mode'),
            'duration'          => $request->input('duration'),
            'duration_unit'     => $request->input('duration_unit') ?: 'hours',
            'starts_at'         => $request->input('starts_at') ?: null,
            'ends_at'           => $request->input('ends_at') ?: null,
            'capacity'          => $request->input('capacity'),
            'price'             => $request->input('price') ?? 0,
            'currency'          => $request->input('currency') ?: 'SAR',
            'learning_outcomes' => json_encode(self::cleanList($request->input('learning_outcomes_json')), JSON_UNESCAPED_UNICODE),
            'prerequisites'     => json_encode(self::cleanList($request->input('prerequisites_json')), JSON_UNESCAPED_UNICODE),
            'syllabus'          => json_encode(self::cleanSyllabus($request->input('syllabus_json')), JSON_UNESCAPED_UNICODE),
        ];

        return array_intersect_key($data, array_flip(Schema::getColumnListing('center_courses')));
    }

    /** slug فريد لجدول center_courses (بيضيف -2 و-3 إذا مكرر) */
    public static function uniqueSlug(?string $title): string
    {
        $base = Str::slug((string) $title) ?: 'course';
        $slug = $base;
        $i = 2;

        while (DB::table('center_courses')->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public static function cleanList($json): array
    {
        $raw = json_decode((string) $json, true);
        if (! is_array($raw)) return [];

        return collect($raw)
            ->filter(fn ($v) => is_string($v))
            ->map(fn ($v) => Str::limit(trim($v), 250, ''))
            ->filter()->unique()->take(20)->values()->all();
    }

    public static function cleanSyllabus($json): array
    {
        $raw = json_decode((string) $json, true);
        if (! is_array($raw)) return [];

        $modules = [];
        foreach (array_slice($raw, 0, 30) as $m) {
            $title = trim($m['title'] ?? '');
            if ($title === '') continue;

            $lessons = collect($m['lessons'] ?? [])
                ->filter(fn ($l) => is_string($l))
                ->map(fn ($l) => Str::limit(trim($l), 250, ''))
                ->filter()->take(40)->values()->all();

            $modules[] = [
                'title'   => Str::limit($title, 150, ''),
                'hours'   => isset($m['hours']) && is_numeric($m['hours']) ? (int) $m['hours'] : null,
                'lessons' => $lessons,
            ];
        }
        return $modules;
    }

    public static function cleanFormFields($json): array
    {
        $raw = json_decode((string) $json, true);
        if (! is_array($raw)) return [];

        $fields = [];
        foreach (array_slice($raw, 0, 30) as $f) {
            $label = trim($f['label'] ?? '');
            if ($label === '') continue;

            $type = in_array($f['type'] ?? '', self::FIELD_TYPES, true) ? $f['type'] : 'text';

            $options = [];
            if ($type === 'select') {
                $options = collect($f['options'] ?? [])->map(fn ($o) => trim($o))->filter()->unique()->values()->all();
                if (! $options) continue;
            }

            $fields[] = [
                'key'      => preg_match('/^f_[a-z0-9]{6,12}$/', $f['key'] ?? '') ? $f['key'] : 'f_' . Str::lower(Str::random(8)),
                'label'    => Str::limit($label, 150, ''),
                'type'     => $type,
                'required' => (bool) ($f['required'] ?? false),
                'options'  => $options,
            ];
        }
        return $fields;
    }

    /** حفظ فورم التسجيل اللي عمله المركز لهالدورة */
    public static function saveForm(int $courseId, Request $request): void
    {
        // صفحة التعديل بتحفظ الفورم من مودالها (route form.update)، فما نلمسه هون
        if (! $request->has('reg_form_json')) {
            return;
        }

        $fields   = self::cleanFormFields($request->input('reg_form_json'));
        $active   = $request->boolean('reg_form_active');
        $existing = CenterCourseForm::where('center_course_id', $courseId)->first();

        if (! $fields) {
            // المركز فضّى الحقول: نوقف الفورم القديم إن وُجد
            if ($existing) $existing->update(['is_active' => false]);
            return;
        }

        // فورم جديد وهو مش مفعّل: ما في داعي نخزنه
        if (! $existing && ! $active) return;

        CenterCourseForm::updateOrCreate(
            ['center_course_id' => $courseId],
            [
                'title'     => $request->input('reg_form_title'),
                'intro'     => $request->input('reg_form_intro'),
                'fields'    => $fields,
                'is_active' => $active,
            ]
        );
    }
}
