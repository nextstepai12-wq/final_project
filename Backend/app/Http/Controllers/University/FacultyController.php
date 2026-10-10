<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FacultyController extends Controller
{
    /**
     * عرض قائمة الكليات التابعة للجامعة الحالية.
     * GET /university/faculties
     */
    public function index()
    {
        $universityId = Auth::user()->university_id;

        $faculties = Faculty::where('university_id', $universityId)
            ->withCount(['deanships', 'majors'])
            ->latest()
            ->get();

        return view('university.faculties.index', compact('faculties'));
    }

    /**
     * عرض فورم إضافة كلية جديدة.
     * GET /university/faculties/create
     */
    public function create()
    {
        $this->authorizeFacultyManagement();
        $faculty = null; // null = وضع إضافة

        return view('university.add-college', compact('faculty'));
    }

    /**
     * حفظ كلية جديدة.
     * POST /university/faculties
     */
    public function store(Request $request)
    {
        $this->authorizeFacultyManagement();
        $university = Auth::user()->university;

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'dean_name'    => ['nullable', 'string', 'max:255'],
            'code'         => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('faculties')->where(
                    fn ($query) => $query->where('university_id', $university->id)
                ),
            ],
            'email'        => ['nullable', 'email', 'max:255'],
            'description'  => ['nullable', 'string'],
            'cover_image'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['university_id'] = $university->id;

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('faculties', 'public');
        }

        Faculty::create($validated);

        return redirect()
                ->route('university.academic-content')
            ->with('success', 'تمت إضافة الكلية بنجاح.');
    }

    /**
     * عرض فورم تعديل كلية موجودة.
     * GET /university/faculties/{faculty}/edit
     */
    public function edit(Faculty $faculty)
    {
        $this->authorizeFacultyManagement();
        $this->authorizeUniversity($faculty);

        return view('university.add-college', compact('faculty'));
    }

    /**
     * حفظ تعديلات كلية موجودة.
     * PUT /university/faculties/{faculty}
     */
    public function update(Request $request, Faculty $faculty)
    {
        $this->authorizeFacultyManagement();
        $this->authorizeUniversity($faculty);

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'dean_name'    => ['nullable', 'string', 'max:255'],
            'code'         => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('faculties')
                    ->where(fn ($query) => $query->where('university_id', $faculty->university_id))
                    ->ignore($faculty->id),
            ],
            'email'        => ['nullable', 'email', 'max:255'],
            'description'  => ['nullable', 'string'],
            'cover_image'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('cover_image')) {

            if ($faculty->cover_image) {
                Storage::disk('public')->delete($faculty->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('faculties', 'public');
        }

        $faculty->update($validated);

        return redirect()
         ->route('university.academic-content')
            ->with('success', 'تم حفظ التعديلات بنجاح.');
    }

    /**
     * حذف كلية.
     * DELETE /university/faculties/{faculty}
     *
     * تنبيه: بسبب cascadeOnDelete على جدول faculties،
     * حذف الكلية بيحذف معها كل العمادات التابعة لها (faculty_id)
     * وبالتالي كل التخصصات التابعة لتلك العمادات (لأن deanship_id إجباري على majors).
     * فكري منيح قبل ما تسمحي بالحذف المباشر من هون، وممكن تضيفي تأكيد إضافي بالفرونت.
     */
    public function destroy(Faculty $faculty)
    {
        $this->authorizeFacultyManagement();
        $this->authorizeUniversity($faculty);

        if ($faculty->cover_image) {
            Storage::disk('public')->delete($faculty->cover_image);
        }

        $faculty->delete();

        return redirect()
         ->route('university.academic-content')
            ->with('success', 'تم حذف الكلية بنجاح.');
    }

    /**
     * تتأكد إنه الكلية فعلاً تابعة لجامعة المستخدم الحالي المسجّل دخوله.
     */
    private function authorizeUniversity(Faculty $faculty): void
    {
        $university = Auth::user()->university;

        abort_unless(
            $faculty->university_id === $university->id,
            403
        );
    }

    private function authorizeFacultyManagement(): void
    {
        $university = Auth::user()->university;

        abort_unless(
            $university && !$university->isCollege(),
            403,
            'إدارة الكليات غير متاحة لهذا النوع من المؤسسات.'
        );
    }
}
