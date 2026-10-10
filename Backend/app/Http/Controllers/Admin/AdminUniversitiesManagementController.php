<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminUniversitiesManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = University::query()
            ->withCount([
                'faculties',
                'deanships',
            ])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = trim((string) $request->input('search'));

                $query->where(function ($query) use ($term): void {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('name_en', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%")
                        ->orWhere('location', 'like', "%{$term}%");
                });
            })
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', $request->input('status'))
            )
            ->when(
                $request->filled('sector'),
                fn ($query) => $query->where('sector', $request->input('sector'))
            );

        $universities = $query
            ->orderBy('name')
            ->get();

        // عدد التخصصات والطلاب لكل جامعة
        $majorCounts = $this->majorCountsByUniversity();
        $studentCounts = $this->studentCountsByUniversity();

        foreach ($universities as $university) {
            $university->majors_count =
                (int) ($majorCounts[$university->id] ?? 0);

            $university->students_count =
                (int) ($studentCounts[$university->id] ?? 0);
        }

        $editing = $request->filled('edit')
            ? University::findOrFail($request->integer('edit'))
            : null;

        $stats = [
            'total' => $universities->count(),

            'active' => $universities
                ->where('status', 'active')
                ->count(),

            'inactive' => $universities
                ->where('status', 'inactive')
                ->count(),

            'faculties' => $universities
                ->sum('faculties_count'),

            'deanships' => $universities
                ->sum('deanships_count'),

            'majors' => $universities
                ->sum('majors_count'),

            'students' => $universities
                ->sum('students_count'),
        ];

        $sectors = University::query()
            ->whereNotNull('sector')
            ->distinct()
            ->orderBy('sector')
            ->pluck('sector');

        return view('admin.admin-universities-management', [
            'universities' => $universities,
            'editing' => $editing,
            'stats' => $stats,
            'sectors' => $sectors,
        ]);
    }

    /**
     * بيانات المؤسسات للواجهة أو AJAX.
     */
    public function data(): JsonResponse
    {
        $universities = University::query()
            ->withCount([
                'faculties',
                'deanships',
            ])
            ->orderBy('name')
            ->get();

        $majorCounts = $this->majorCountsByUniversity();
        $studentCounts = $this->studentCountsByUniversity();

        return response()->json([
            'status' => 'success',

            'data' => $universities->map(
                function (University $university) use (
                    $majorCounts,
                    $studentCounts
                ): array {
                    return [
                        'id' => $university->id,
                        'name' => $university->name,
                        'name_en' => $university->name_en,
                        'code' => $university->code,
                        'location' => $university->location,
                        'sector' => $university->sector,
                        'type' => $university->type,
                        'status' => $university->status,
                        'website_url' => $university->website_url,
                        'description' => $university->description,
                        'logo' => $university->logo,
                        'updated_at' => $university->updated_at?->toDateString(),

                        'faculties_count' =>
                            (int) $university->faculties_count,

                        'deanships_count' =>
                            (int) $university->deanships_count,

                        'majors_count' =>
                            (int) ($majorCounts[$university->id] ?? 0),

                        'students_count' =>
                            (int) ($studentCounts[$university->id] ?? 0),
                    ];
                }
            ),
        ]);
    }

    /**
     * تغيير حالة عدة مؤسسات دفعة واحدة.
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => [
                'required',
                'integer',
                'exists:universities,id',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        University::whereIn('id', $data['ids'])
            ->update([
                'status' => $data['status'],
            ]);

        return response()->json([
            'status' => 'success',
        ]);
    }

    /**
     * إضافة مؤسسة أكاديمية.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validatedData($request);

        $data['type'] = $data['type'] ?? 'university';

        $university = University::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $university,
            ], 201);
        }

        return redirect()
            ->route('admin.admin-universities-management')
            ->with(
                'success',
                'تمت إضافة المؤسسة الأكاديمية بنجاح.'
            );
    }

    /**
     * تعديل مؤسسة أكاديمية.
     */
    public function update(
        Request $request,
        University $university
    ): RedirectResponse|JsonResponse {
        $university->update(
            $this->validatedData($request, $university)
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $university->fresh(),
            ]);
        }

        return redirect()
            ->route('admin.admin-universities-management')
            ->with(
                'success',
                'تم تحديث بيانات المؤسسة بنجاح.'
            );
    }

    /**
     * حذف مؤسسة.
     *
     * يمنع الحذف إذا كانت مرتبطة ببيانات أكاديمية.
     * التخصصات تُغطّى عبر الكليات والعمادات.
     */
    public function destroy(
        Request $request,
        University $university
    ): RedirectResponse|JsonResponse {
        $hasRelations =
            $university->faculties()->exists()
            || $university->deanships()->exists()
            || $university->scholarships()->exists()
            || $university->courses()->exists()
            || $university->studyPlans()->exists()
            || DB::table('student_profiles')
                ->where('current_university_id', $university->id)
                ->exists();

        $message =
            'لا يمكن حذف مؤسسة مرتبطة بكليات أو عمادات أو تخصصات أو طلاب أو بيانات أكاديمية.';

        if (!$hasRelations) {
            try {
                $university->delete();
            } catch (QueryException $e) {
                // حماية من الـ race condition: قاعدة البيانات رفضت الحذف
                $hasRelations = true;
            }
        }

        if ($hasRelations) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $message,
                ], 409);
            }

            return redirect()
                ->route('admin.admin-universities-management')
                ->with('error', $message);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
            ]);
        }

        return redirect()
            ->route('admin.admin-universities-management')
            ->with(
                'success',
                'تم حذف المؤسسة الأكاديمية.'
            );
    }

    /**
     * تصدير المؤسسات إلى CSV.
     */
    public function export(): StreamedResponse
    {
        return response()->streamDownload(
            function (): void {
                $output = fopen('php://output', 'w');

                fwrite($output, "\xEF\xBB\xBF");

                fputcsv($output, [
                    'ID',
                    'الاسم',
                    'الاسم بالإنجليزية',
                    'الرمز',
                    'الموقع',
                    'القطاع',
                    'الحالة',
                    'الموقع الإلكتروني',
                ]);

                University::query()->chunkById(
                    200,
                    function ($universities) use ($output): void {
                        foreach ($universities as $university) {
                            fputcsv($output, [
                                $university->id,
                                $this->csvSafe($university->name),
                                $this->csvSafe($university->name_en),
                                $this->csvSafe($university->code),
                                $this->csvSafe($university->location),
                                $this->csvSafe($university->sector),
                                $university->status,
                                $this->csvSafe($university->website_url),
                            ]);
                        }
                    }
                );

                fclose($output);
            },
            'universities.csv',
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]
        );
    }

    /**
     * عدد التخصصات لكل جامعة (عن طريق العمادة أو الكلية).
     */
    private function majorCountsByUniversity(): Collection
    {
        $universityId =
            'COALESCE(deanships.university_id, faculties.university_id)';

        return DB::table('majors')
            ->leftJoin('deanships', 'deanships.id', '=', 'majors.deanship_id')
            ->leftJoin('faculties', 'faculties.id', '=', 'majors.faculty_id')
            ->whereRaw("{$universityId} IS NOT NULL")
            ->selectRaw("{$universityId} as university_id")
            ->selectRaw('COUNT(majors.id) as majors_count')
            ->groupByRaw($universityId)
            ->pluck('majors_count', 'university_id');
    }

    /**
     * عدد الطلاب لكل جامعة (حسب current_university_id).
     */
    private function studentCountsByUniversity(): Collection
    {
        return DB::table('student_profiles')
            ->whereNotNull('current_university_id')
            ->select(
                'current_university_id',
                DB::raw('COUNT(*) as students_count')
            )
            ->groupBy('current_university_id')
            ->pluck('students_count', 'current_university_id');
    }

    /**
     * منع CSV Injection في Excel.
     */
    private function csvSafe(mixed $value): mixed
    {
        if (
            is_string($value)
            && $value !== ''
            && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)
        ) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * التحقق من بيانات المؤسسة.
     */
    private function validatedData(
        Request $request,
        ?University $university = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'name_en' => [
                'nullable',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('universities', 'code')
                    ->ignore($university?->id),
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sector' => [
                'nullable',
                'string',
                'max:30',
            ],

            'type' => [
                'sometimes',
                Rule::in([
                    'university',
                    'college',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            'website_url' => [
                'nullable',
                'url:http,https',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);
    }
}
