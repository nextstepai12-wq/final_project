<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UniversityProfileController extends Controller
{
    /**
     * عرض صفحة الملف العام للجامعة
     */
    public function index()
    {
        $university = $this->getUniversity();

        return view('university.settings-general', compact('university'));
    }

    /**
     * تحديث البيانات العامة للجامعة
     *
     * ملاحظة: نفس الراوت بيستقبل فورمين مختلفين بالصفحة:
     *  - فورم الهوية: name, description, vision_mission
     *  - فورم التواصل: phone, email, location, website_url, type
     * عشان هيك "name" لازم تكون sometimes|required، لأن فورم التواصل ما فيه name.
     */
    public function update(Request $request)
    {
        $university = $this->getUniversity();

        $validated = $request->validate([
            'name'           => ['sometimes', 'required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'vision_mission' => ['nullable', 'string'],
            'location'       => ['nullable', 'string', 'max:255'],
            'website_url'    => ['nullable', 'url', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'email'          => ['nullable', 'email', 'max:255'],
            // type قيمة تحدد نوع الكيان (isCollege() بالمودل بتعتمد على 'college')، مش نص حر
            'type'           => ['nullable', Rule::in(['university', 'college'])],
        ]);

        // بتحدّث بس الحقول اللي إجت بالطلب (الحقول الغايبة ما بتتمسح)
        $university->update($validated);

        return redirect()
            ->route('university.settings-general')
            ->with('success', 'تم تحديث بيانات الجامعة بنجاح.');
    }

    /**
     * تحديث شعار الجامعة
     */
    public function updateLogo(Request $request)
    {
        $university = $this->getUniversity();

        $request->validate([
            'logo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        // حذف الشعار القديم
        if ($university->logo) {
            Storage::disk('public')->delete($university->logo);
        }

        // تخزين الشعار الجديد
        $logoPath = $request->file('logo')->store(
            'universities/logos',
            'public'
        );

        $university->update([
            'logo' => $logoPath,
        ]);

        return redirect()
            ->route('university.settings-general')
            ->with('success', 'تم تحديث شعار الجامعة بنجاح.');
    }

    /**
     * تحديث صورة الغلاف
     */
    public function updateCover(Request $request)
    {
        $university = $this->getUniversity();

        $request->validate([
            'cover_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        // حذف صورة الغلاف القديمة
        if ($university->cover_image) {
            Storage::disk('public')->delete($university->cover_image);
        }

        // تخزين صورة الغلاف الجديدة
        $coverPath = $request->file('cover_image')->store(
            'universities/covers',
            'public'
        );

        $university->update([
            'cover_image' => $coverPath,
        ]);

        return redirect()
            ->route('university.settings-general')
            ->with('success', 'تم تحديث صورة الغلاف بنجاح.');
    }

    /**
     * الحصول على الجامعة المرتبطة بالمستخدم الحالي
     */
    private function getUniversity(): University
    {
        $university = Auth::user()->university;

        abort_if(
            !$university,
            403,
            'حسابك غير مربوط بأي جامعة.'
        );

        return $university;
    }
}
