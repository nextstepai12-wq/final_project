<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeanshipController extends Controller
{
    /**
     * List all deanships belonging to the authenticated user's university.
     */
    public function index(): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $deanships = Deanship::where('university_id', $universityId)
            ->with('faculty')
            ->withCount('majors')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $deanships,
        ]);
    }

    /**
     * Show one deanship.
     */
    public function show($id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $deanship = Deanship::where('university_id', $universityId)
            ->with('faculty')
            ->withCount('majors')
            ->find($id);

        if (!$deanship) {
            return response()->json([
                'status' => 'error',
                'message' => 'العمادة غير موجودة.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $deanship,
        ]);
    }

    /**
     * Create a new deanship.
     */
    public function store(Request $request): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'code' => ['nullable', 'string', 'max:50'],
            'dean_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'departments' => ['nullable', 'array'],
            'departments.*' => ['string', 'max:255'],
            'status' => ['nullable', 'string', 'in:draft,published'],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        // Prevent using a faculty belonging to another university.
        if (!empty($validated['faculty_id'])) {
            $facultyBelongsToUniversity = Faculty::where('id', $validated['faculty_id'])
                ->where('university_id', $universityId)
                ->exists();

            if (!$facultyBelongsToUniversity) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الكلية المختارة لا تتبع جامعتك.',
                ], 403);
            }
        }

        $validated['university_id'] = $universityId;

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request
                ->file('cover_image')
                ->store('deanships', 'public');
        }

        $deanship = Deanship::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'تمت إضافة العمادة بنجاح.',
            'data' => $deanship->load('faculty'),
        ], 201);
    }

    /**
     * Update a deanship.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $deanship = Deanship::where('university_id', $universityId)
            ->find($id);

        if (!$deanship) {
            return response()->json([
                'status' => 'error',
                'message' => 'العمادة غير موجودة.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
            'code' => ['nullable', 'string', 'max:50'],
            'dean_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'departments' => ['nullable', 'array'],
            'departments.*' => ['string', 'max:255'],
            'status' => ['nullable', 'string', 'in:draft,published'],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        if (!empty($validated['faculty_id'])) {
            $facultyBelongsToUniversity = Faculty::where('id', $validated['faculty_id'])
                ->where('university_id', $universityId)
                ->exists();

            if (!$facultyBelongsToUniversity) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'الكلية المختارة لا تتبع جامعتك.',
                ], 403);
            }
        }

        if ($request->hasFile('cover_image')) {
            if ($deanship->cover_image) {
                Storage::disk('public')->delete($deanship->cover_image);
            }

            $validated['cover_image'] = $request
                ->file('cover_image')
                ->store('deanships', 'public');
        }

        $deanship->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث العمادة بنجاح.',
            'data' => $deanship->fresh()->load('faculty'),
        ]);
    }

    /**
     * Delete a deanship.
     */
    public function destroy($id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $deanship = Deanship::where('university_id', $universityId)
            ->find($id);

        if (!$deanship) {
            return response()->json([
                'status' => 'error',
                'message' => 'العمادة غير موجودة.',
            ], 404);
        }

        if ($deanship->cover_image) {
            Storage::disk('public')->delete($deanship->cover_image);
        }

        $deanship->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف العمادة بنجاح.',
        ]);
    }
}
