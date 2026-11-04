<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UniversityProfileController extends Controller
{
    /**
     * جلب الجامعة المرتبطة بالمستخدم الحالي.
     */
    private function getUniversity(Request $request): University
    {
        $university = $request->user()->university;

        abort_if(
            !$university,
            403,
            'حسابك غير مربوط بأي جامعة.'
        );

        return $university;
    }

    /**
     * عرض البيانات العامة للجامعة.
     */
    public function index(Request $request): JsonResponse
    {
        $university = $this->getUniversity($request);

        return response()->json([
            'success' => true,
            'data' => $this->serializeUniversity($university),
        ]);
    }

    /**
     * تحديث البيانات العامة للجامعة.
     */
    public function update(Request $request): JsonResponse
    {
        $university = $this->getUniversity($request);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'vision_mission' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'type' => ['nullable', Rule::in(['university', 'college'])],
        ]);

        $university->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث بيانات الجامعة بنجاح.',
            'data' => $this->serializeUniversity($university->fresh()),
        ]);
    }

    /**
     * تحديث شعار الجامعة.
     */
    public function updateLogo(Request $request): JsonResponse
    {
        $university = $this->getUniversity($request);

        $validated = $request->validate([
            'logo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $oldPath = $university->logo;

        $newPath = $request->file('logo')->store(
            'universities/logos',
            'public'
        );

        if (!$newPath) {
            return response()->json([
                'success' => false,
                'message' => 'تعذر تخزين شعار الجامعة.',
            ], 500);
        }

        $university->update([
            'logo' => $newPath,
        ]);

        // حذف الشعار القديم بعد نجاح تحديث مسار الشعار الجديد.
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $university->refresh();

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث شعار الجامعة بنجاح.',
            'data' => [
                'logo' => $university->logo,
                'logo_url' => Storage::disk('public')->url($university->logo),
            ],
        ]);
    }

    /**
     * تحديث صورة غلاف الجامعة.
     */
    public function updateCover(Request $request): JsonResponse
    {
        $university = $this->getUniversity($request);

        $request->validate([
            'cover_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $oldPath = $university->cover_image;

        $newPath = $request->file('cover_image')->store(
            'universities/covers',
            'public'
        );

        if (!$newPath) {
            return response()->json([
                'success' => false,
                'message' => 'تعذر تخزين صورة غلاف الجامعة.',
            ], 500);
        }

        $university->update([
            'cover_image' => $newPath,
        ]);

        // حذف صورة الغلاف القديمة بعد نجاح تحديث المسار الجديد.
        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $university->refresh();

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث صورة غلاف الجامعة بنجاح.',
            'data' => [
                'cover_image' => $university->cover_image,
                'cover_image_url' => Storage::disk('public')->url($university->cover_image),
            ],
        ]);
    }

    /**
     * تجهيز بيانات الجامعة للاستجابة بصيغة JSON.
     */
    private function serializeUniversity(University $university): array
    {
        return [
            'id' => $university->id,
            'name' => $university->name,
            'description' => $university->description,
            'vision_mission' => $university->vision_mission,
            'location' => $university->location,
            'website_url' => $university->website_url,
            'phone' => $university->phone,
            'email' => $university->email,
            'type' => $university->type,

            'logo' => $university->logo,
            'logo_url' => $university->logo
                ? Storage::disk('public')->url($university->logo)
                : null,

            'cover_image' => $university->cover_image,
            'cover_image_url' => $university->cover_image
                ? Storage::disk('public')->url($university->cover_image)
                : null,
        ];
    }
}
