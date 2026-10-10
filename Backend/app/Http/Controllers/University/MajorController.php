<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Major;
use App\Models\Notification;
use App\Services\MajorService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MajorController extends Controller
{
    use ResolvesInstitution;

    public function __construct(private readonly MajorService $majorService) {}

    /** قائمة البرامج */
    public function index()
    {
        [$university] = $this->institution();

        $majors = Major::with('deanship.faculty')
            ->whereHas('deanship', fn ($query) => $query->where('university_id', $university->id))
            ->latest()
            ->get();

        return view('university.majors', [
            'majors'    => $majors,
            'faculties' => $this->facultiesFor($university),
            'deanships' => $this->deanshipsFor($university),
            ...$this->institutionFlags(),
        ]);
    }

    /** صفحة إضافة برنامج */
    public function create()
    {
        [$university] = $this->institution();

        return view('university.majors', [
            'faculties' => $this->facultiesFor($university),
            'deanships' => $this->deanshipsFor($university),
            'studyPlans' => collect(),
            ...$this->institutionFlags(),
        ]);
    }

    /** صفحة تعديل برنامج */
    public function edit(Major $major)
    {
        $this->authorize('view', $major);

        [$university] = $this->institution();

        $major->load([
            'currentStudyPlan.studyPlanCourses.prerequisites',
            'studyPlans' => fn ($query) => $query
                ->orderByDesc('academic_year')
                ->orderByDesc('id'),
        ]);

        return view('university.majors', [
            'major'            => $major,
            'currentStudyPlan' => $major->currentStudyPlan,
            'studyPlans'       => $major->studyPlans,
            'faculties'        => $this->facultiesFor($university),
            'deanships'        => $this->deanshipsFor($university),
            ...$this->institutionFlags(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $major = $this->majorService->create($request);

            $this->notify('إضافة تخصص جديد 🎓', 'تمت إضافة تخصص جديد بنجاح: ' . ($major->name ?? ''));

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إضافة التخصص بنجاح.',
                    'data'    => $major,
                ]);
            }

            return redirect()->route('university.majors')->with('success', 'تم إضافة التخصص بنجاح.');
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (\Exception $e) {
            return $this->saveError($e);
        }
    }

    public function update(Request $request, Major $major)
    {
        try {
            $this->authorize('update', $major);
            $major = $this->majorService->update($request, $major);

            $this->notify('تحديث تخصص أكاديمي ✏️', 'تم تحديث بيانات التخصص: ' . ($major->name ?? ''));

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث التخصص بنجاح.',
                'data'    => $major,
            ]);
        } catch (ValidationException $e) {
            return $this->validationError($e);
        } catch (\Exception $e) {
            return $this->saveError($e);
        }
    }

    public function destroy(Major $major)
    {
        $this->authorize('delete', $major);
        $major->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التخصص بنجاح.',
        ]);
    }

    // ---------- مساعدات خاصة بهذا الكنترولر ----------

    private function notify(string $title, string $description): void
    {
        Notification::create([
            'university_id' => auth()->user()->university_id,
            'title'         => $title,
            'description'   => $description,
            'category'      => 'programs',
        ]);
    }

    private function validationError(ValidationException $e)
    {
        return response()->json([
            'success' => false,
            'message' => 'تعذر حفظ البرنامج',
            'errors'  => $e->errors(),
        ], 422);
    }

    private function saveError(\Exception $e)
    {
        report($e);

        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء الحفظ.',
            'error'   => config('app.debug') ? $e->getMessage() : null,
        ], 422);
    }
}
