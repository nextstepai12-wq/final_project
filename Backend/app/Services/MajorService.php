<?php

namespace App\Services;

use App\Models\Deanship;
use App\Models\Faculty;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MajorService
{
    public function rules(): array
    {
        return [
            'college_id'     => ['nullable', 'exists:faculties,id'],
            'deanship_id'    => ['required', 'exists:deanships,id'],
            'name'           => ['required', 'string', 'max:255'],
            'degree'         => ['required', 'in:diploma,bachelor,master,phd'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:8'],
            'track_ids'      => ['nullable', 'string'],
            'admission_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'goals'          => ['required', 'string'],
            'qualifications' => ['required', 'string'],
            'skills'         => ['nullable'],
            'target_skills'   => ['nullable', 'array'],
            'target_skills.*' => ['string'],
            'career_paths'    => ['nullable', 'array'],
            'career_paths.*'  => ['string'],
            'journey'                 => ['nullable', 'array'],
            'journey.*.key'           => ['nullable', 'string'],
            'journey.*.title'         => ['required', 'string'],
            'journey.*.description'   => ['nullable', 'string'],
            'career_opportunities'                 => ['nullable', 'array'],
            'career_opportunities.*.title'         => ['required', 'string'],
            'career_opportunities.*.description'   => ['nullable', 'string'],
            'study_plan'      => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'status'          => ['required', 'in:draft,published'],

            'min_high_school_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'credit_hour_fee'       => ['nullable', 'numeric', 'min:0'],
            'total_credit_hours'    => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'deanship_id.required'    => 'يجب اختيار العمادة.',
            'deanship_id.exists'      => 'العمادة المحددة غير موجودة.',
            'college_id.exists'       => 'الكلية المحددة غير موجودة.',
            'name.required'           => 'اسم التخصص مطلوب.',
            'degree.required'         => 'يجب اختيار الدرجة العلمية.',
            'duration_years.required' => 'مدة الدراسة مطلوبة.',
            'goals.required'          => 'أهداف التخصص مطلوبة.',
            'qualifications.required' => 'مؤهلات الطالب مطلوبة.',
            'study_plan.mimes'        => 'الخطة الدراسية يجب أن تكون PDF فقط.',
            'study_plan.max'          => 'الحد الأقصى لحجم الخطة الدراسية هو 20 ميجابايت.',
            'min_high_school_score.numeric' => 'معدل الثانوية يجب أن يكون رقمًا.',
            'credit_hour_fee.numeric'       => 'سعر الساعة المعتمدة يجب أن يكون رقمًا.',
            'total_credit_hours.integer'    => 'إجمالي الساعات المعتمدة يجب أن يكون رقمًا صحيحًا.',
        ];
    }

    public function mapRequestToMajorData(Request $request, array $validated): array
    {
        $parseJsonIfString = function ($value) {
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
            }
            return $value;
        };

        $normalizeStringArray = function ($items) use ($parseJsonIfString) {
            $items = $parseJsonIfString($items);
            return collect($items ?? [])
                ->map(function ($item) {
                    if (is_string($item) && str_starts_with(trim($item), '{')) {
                        return json_decode($item, true)['title'] ?? $item;
                    }
                    return $item;
                })
                ->filter()
                ->values()
                ->all();
        };

        $data = [
            'title'                  => $validated['name'],
            'faculty_id'             => $validated['college_id'] ?? null,
            'deanship_id'            => $validated['deanship_id'],
            'degree'                 => $validated['degree'],
            'duration_years'         => $validated['duration_years'],
            'min_high_school_score'  => $validated['min_high_school_score'] ?? 0,
            'credit_hour_fee'        => $validated['credit_hour_fee'] ?? 0,
            'total_credit_hours'     => $validated['total_credit_hours'] ?? 0,
            'track_ids'              => $request->filled('track_ids')
                ? array_values(array_filter(explode(',', $request->input('track_ids'))))
                : [],
            'admission_rate'         => $validated['admission_rate'] ?? null,
            'goals'                  => $validated['goals'],
            'description'            => $request->input('description', ''),
            'qualifications'         => $validated['qualifications'],
            'skills'                 => $parseJsonIfString($request->input('skills', [])),
            'target_skills'          => $normalizeStringArray($request->input('target_skills', [])),
            'journey'                => $parseJsonIfString($request->input('journey', [])),
            'career_paths'           => $normalizeStringArray($request->input('career_paths', [])),
            'career_opportunities'   => $parseJsonIfString($request->input('career_opportunities', [])),
            'status'                 => $validated['status'],
        ];

        if ($request->hasFile('study_plan')) {
            $path = $request->file('study_plan')->store('study_plans', 'public');
            $data['study_plan_file_url'] = Storage::url($path);
        }

        return $data;
    }

    /**
     * يقيّد العمادة والكلية (والتخصص نفسه عند التعديل) بجامعة المستخدم.
     * الـ admin يتجاوز، وأي دور غير university مرفوض.
     */
protected function assertOwnership(Request $request, array $validated, ?Major $major = null): void
{
    $user = $request->user();

    abort_unless($user, 401);

    $isAdmin = $user->role === 'admin';

    if (! $isAdmin) {
        abort_if(
            $user->role !== 'university' || $user->university_id === null,
            403,
            'غير مصرّح لك بهذا الإجراء.'
        );

        $universityId = (int) $user->university_id;

        // عند التعديل: كل الروابط الحالية للتخصص لازم تتبع جامعته
        if ($major) {
            $major->loadMissing(['faculty:id,university_id', 'deanship:id,university_id']);

            $linked = collect([
                $major->faculty?->university_id,
                $major->deanship?->university_id,
            ])->filter(fn ($id) => $id !== null);

            abort_if(
                $linked->isEmpty() || $linked->contains(fn ($id) => (int) $id !== $universityId),
                403,
                'هذا التخصص لا يتبع جامعتك.'
            );
        }
    }

    $errors = [];

    $deanship = Deanship::select('id', 'university_id', 'faculty_id')->find($validated['deanship_id']);

    if (! $isAdmin && (! $deanship || (int) $deanship->university_id !== $universityId)) {
        $errors['deanship_id'] = ['العمادة المحددة لا تتبع جامعتك.'];
    }

    if (! empty($validated['college_id'])) {
        $faculty = Faculty::select('id', 'university_id')->find($validated['college_id']);

        if (! $isAdmin && (! $faculty || (int) $faculty->university_id !== $universityId)) {
            $errors['college_id'] = ['الكلية المحددة لا تتبع جامعتك.'];
        } elseif ($deanship && $faculty
            && (int) $faculty->university_id !== (int) $deanship->university_id) {
            // يغطي حالة الـ admin: كلية من جامعة وعمادة من جامعة ثانية
            $errors['college_id'] = ['الكلية والعمادة من جامعتين مختلفتين.'];
        } elseif ($deanship && $deanship->faculty_id !== null
            && (int) $deanship->faculty_id !== (int) $validated['college_id']) {
            $errors['college_id'] = ['الكلية المحددة لا تتبع العمادة المختارة.'];
        }
    }

    if ($errors) {
        throw ValidationException::withMessages($errors);
    }
}
    public function create(Request $request): Major
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $this->assertOwnership($request, $validated);

        return Major::create($this->mapRequestToMajorData($request, $validated));
    }

    public function update(Request $request, Major $major): Major
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $this->assertOwnership($request, $validated, $major);

        $major->update($this->mapRequestToMajorData($request, $validated));

        return $major->fresh();
    }














}
