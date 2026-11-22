<?php

namespace App\Http\Controllers\Center;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileEditController extends CenterController
{
    public function __invoke(): Response
    {
        return response()->view('center.profile-edit', ['center' => $this->center()]);
    }

      public function update(Request $request): RedirectResponse
    {
        $center = $this->center();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'commercial_registration' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'tvtc_license_number' => ['nullable', 'string', 'max:255'],
            'zatca_tax_number' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'social_twitter' => ['nullable', 'string', 'max:255'],
            'social_linkedin' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'social_instagram' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:3072'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        // معالجة وحفظ الشعار (Logo)
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('centers/logos', 'public');
            $validated['logo_path'] = $logoPath;
        }

        // معالجة وحفظ الغلاف (Cover)
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('centers/covers', 'public');
            $validated['cover_image_path'] = $coverPath;
        }

        unset($validated['logo'], $validated['cover_image']);

        $center->update($validated);

        return redirect()
            ->route('center.profile.edit')
            ->with('status', 'تم حفظ بيانات المركز والصور بنجاح.');
    }
}
