<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use App\Models\Major;
use App\Services\MajorService;
use Illuminate\Http\Request;
use App\Models\Notification;

class MajorController extends Controller
{
  public function __construct(private readonly MajorService $majorService) {}

    public function store(Request $request)
    {
        try {
            $major = $this->majorService->create($request);


            Notification::create([
                'university_id' => auth()->user()->university_id,
                'title'         => 'إضافة تخصص جديد 🎓',
                'description'   => 'تمت إضافة تخصص جديد بنجاح: ' . ($major->name ?? ''),
                'category'      => 'programs', // ← التصنيف لربطه بصفحة التخصصات
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true, 'message' => 'تم إضافة التخصص بنجاح.', 'data' => $major], 200);
            }

            return redirect()->route('university.majors')->with('success', 'تم إضافة التخصص بنجاح.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'تعذر حفظ البرنامج', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'حدث خطأ أثناء الحفظ.', 'error' => $e->getMessage()], 422);
        }
    }

    public function create()
    {
        return $this->Majors();
    }

   public function edit(Major $major)
{
    $this->authorize('view', $major);

    $universityId = auth()->user()->university_id;
    $faculties = Faculty::where('university_id', $universityId)->get();
    $deanships = Deanship::where('university_id', $universityId)->get();
    $universityHasColleges = $faculties->isNotEmpty();

    $major->load([
        'currentStudyPlan.studyPlanCourses.prerequisites',
    ]);

    $currentStudyPlan = $major->currentStudyPlan; // ← الإضافة المطلوبة

    return view('university.majors', compact(
        'major', 'deanships', 'faculties', 'universityHasColleges', 'currentStudyPlan'
    ));
}
    public function update(Request $request, Major $major)
    {
        try {
            $this->authorize('update', $major);
            $major = $this->majorService->update($request, $major);

            // ========================================================
            // 🔥 إضافة الإشعار الخاص بتحديث التخصص
            // ========================================================
            Notification::create([
                'university_id' => auth()->user()->university_id,
                'title'         => 'تحديث تخصص أكاديمي ✏️',
                'description'   => 'تم تحديث بيانات التخصص: ' . ($major->name ?? ''),
                'category'      => 'programs',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث التخصص بنجاح.',
                'data' => $major,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'تعذر حفظ البرنامج', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'حدث خطأ أثناء الحفظ.', 'error' => $e->getMessage()], 422);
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

    public function Majors()
    {
        $universityId = auth()->user()->university_id;

        $majors = Major::with(['deanship', 'faculty'])
            ->where(function ($query) use ($universityId) {
                $query
                    ->whereHas('deanship', fn ($q) => $q->where('university_id', $universityId))
                    ->orWhereHas('faculty', fn ($q) => $q->where('university_id', $universityId));
            })
            ->latest()
            ->get();

        $faculties = Faculty::where('university_id', $universityId)->get();
        $deanships = Deanship::where('university_id', $universityId)->get();
        $universityHasColleges = $faculties->isNotEmpty();

        return view('university.majors', compact(
            'majors', 'deanships', 'faculties', 'universityHasColleges'
        ));
    }


}
