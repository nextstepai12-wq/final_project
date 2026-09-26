<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DeanshipController extends Controller
{
    /**
     * عرض قائمة العمادات التابعة للجامعة الحالية.
     * GET /university/deanships
     */
    public function index()
    {
        $universityId = Auth::user()->university_id;

        $deanships = Deanship::where('university_id', $universityId)
            ->with('faculty') // عشان تعرفي كل عمادة تابعة لأي كلية (أو عامة)
            ->withCount('majors')
            ->latest()
            ->get();

        return view('university.deanships.index', compact('deanships'));
    }

    /**
     * عرض فورم إضافة عمادة جديدة.
     * GET /university/deanships/create
     */
    public function create()
    {
        $deanship = null; // null = وضع إضافة

        // بتحتاجيها بالفورم عشان تختاري الكلية الأب (اختياري)
        $faculties = Faculty::where('university_id', Auth::user()->university_id)
            ->orderBy('name')
            ->get();

        return view('university.adddeanship', compact('deanship', 'faculties'));
    }

    /**
     * حفظ عمادة جديدة.
     * POST /university/deanships
     */
    public function store(Request $request)
    {
        $university = Auth::user()->university;

       $validated = $request->validate([
    'name'         => ['required', 'string', 'max:255'],
    'faculty_id'   => ['nullable', 'exists:faculties,id'],
    'code'         => ['nullable', 'string', 'max:50'],
    'dean_name'    => ['nullable', 'string', 'max:255'],
    'email'        => ['nullable', 'email', 'max:255'],
    'phone'        => ['nullable', 'string', 'max:50'],
    'description'  => ['nullable', 'string'],
    'departments'  => ['nullable', 'array'],
    'departments.*' => ['string', 'max:255'],
    'status'       => ['nullable', 'string', 'in:draft,published'],
    'cover_image'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
]);

        // تأكيد إضافي: الكلية المختارة (لو فيه) لازم تتبع نفس الجامعة
        if (!empty($validated['faculty_id'])) {
            $belongsToUniversity = Faculty::where('id', $validated['faculty_id'])
                ->where('university_id', $university->id)
                ->exists();

            abort_unless($belongsToUniversity, 403, 'الكلية المختارة لا تتبع جامعتك.');
        }

        $validated['university_id'] = $university->id;

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('deanships', 'public');
        }

     
$deanship = Deanship::create($validated);

if ($request->wantsJson()) {
    return response()->json([
        'status'  => 'success',
        'message' => 'تمت إضافة العمادة بنجاح.',
        'data'    => $deanship,
    ]);
}

return redirect()
    ->route('university.academic-content')
    ->with('success', 'تمت إضافة العمادة بنجاح.');
    }

    /**
     * عرض فورم تعديل عمادة موجودة.
     * GET /university/deanships/{deanship}/edit
     */
    public function edit(Deanship $deanship)
    {
        $this->authorizeUniversity($deanship);

        $faculties = Faculty::where('university_id', Auth::user()->university_id)
            ->orderBy('name')
            ->get();

        return view('university.adddeanship', compact('deanship', 'faculties'));
    }

    /**
     * حفظ تعديلات عمادة موجودة.
     * PUT /university/deanships/{deanship}
     */
    public function update(Request $request, Deanship $deanship)
    {
        $this->authorizeUniversity($deanship);
$validated = $request->validate([
    'name'         => ['required', 'string', 'max:255'],
    'faculty_id'   => ['nullable', 'exists:faculties,id'],
    'code'         => ['nullable', 'string', 'max:50'],
    'dean_name'    => ['nullable', 'string', 'max:255'],
    'email'        => ['nullable', 'email', 'max:255'],
    'phone'        => ['nullable', 'string', 'max:50'],
    'description'  => ['nullable', 'string'],
    'departments'  => ['nullable', 'array'],
    'departments.*' => ['string', 'max:255'],
    'status'       => ['nullable', 'string', 'in:draft,published'],
    'cover_image'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
]);

        if (!empty($validated['faculty_id'])) {
            $belongsToUniversity = Faculty::where('id', $validated['faculty_id'])
                ->where('university_id', Auth::user()->university_id)
                ->exists();

            abort_unless($belongsToUniversity, 403, 'الكلية المختارة لا تتبع جامعتك.');
        }

        if ($request->hasFile('cover_image')) {

            if ($deanship->cover_image) {
                Storage::disk('public')->delete($deanship->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('deanships', 'public');
        }

 $deanship->update($validated);

if ($request->wantsJson()) {
    return response()->json([
        'status'  => 'success',
        'message' => 'تم حفظ التعديلات بنجاح.',
        'data'    => $deanship,
    ]);
}

return redirect()
    ->route('university.academic-content')
    ->with('success', 'تم حفظ التعديلات بنجاح.');
    }

    /**
     * حذف عمادة.
     * DELETE /university/deanships/{deanship}
     *
     * تنبيه: بما إنه deanship_id إجباري على جدول majors مع cascadeOnDelete،
     * حذف العمادة بيحذف معه كل التخصصات التابعة إلها مباشرة. لازم تأكيد واضح بالواجهة.
     */
    public function destroy(Deanship $deanship)
    {
        $this->authorizeUniversity($deanship);

        if ($deanship->cover_image) {
            Storage::disk('public')->delete($deanship->cover_image);
        }

        $deanship->delete();

        return redirect()
            ->route('university.deanships.index')
            ->with('success', 'تم حذف العمادة بنجاح.');
    }

    private function authorizeUniversity(Deanship $deanship): void
    {
        $university = Auth::user()->university;

        abort_unless(
            $deanship->university_id === $university->id,
            403
        );
    }
}
