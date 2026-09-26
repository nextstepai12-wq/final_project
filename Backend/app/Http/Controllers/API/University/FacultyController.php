<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacultyController extends Controller
{
    /**
     * List all faculties belonging to the authenticated user's university.
     */
    public function index(): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $faculties = Faculty::where('university_id', $universityId)
            ->withCount('deanships')
            ->withCount('majors')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $faculties,
        ]);
    }

    /**
     * Show one faculty.
     */
    public function show($id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $faculty = Faculty::where('university_id', $universityId)
            ->with([
                'deanships',
                'majors',
            ])
            ->find($id);

        if (!$faculty) {
            return response()->json([
                'status' => 'error',
                'message' => 'الكلية غير موجودة.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $faculty,
        ]);
    }

    /**
     * Create a new faculty.
     */
    public function store(Request $request): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'dean_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $validated['university_id'] = $universityId;

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request
                ->file('cover_image')
                ->store('faculties', 'public');
        }

        $faculty = Faculty::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'تمت إضافة الكلية بنجاح.',
            'data' => $faculty,
        ], 201);
    }

    /**
     * Update a faculty.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $faculty = Faculty::where('university_id', $universityId)
            ->find($id);

        if (!$faculty) {
            return response()->json([
                'status' => 'error',
                'message' => 'الكلية غير موجودة.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'dean_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($faculty->cover_image) {
                Storage::disk('public')->delete($faculty->cover_image);
            }

            $validated['cover_image'] = $request
                ->file('cover_image')
                ->store('faculties', 'public');
        }

        $faculty->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث الكلية بنجاح.',
            'data' => $faculty->fresh(),
        ]);
    }

    /**
     * Delete a faculty.
     */
    public function destroy($id): JsonResponse
    {
        $universityId = auth()->user()->university_id;

        $faculty = Faculty::where('university_id', $universityId)
            ->find($id);

        if (!$faculty) {
            return response()->json([
                'status' => 'error',
                'message' => 'الكلية غير موجودة.',
            ], 404);
        }

        if ($faculty->cover_image) {
            Storage::disk('public')->delete($faculty->cover_image);
        }

        $faculty->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف الكلية بنجاح.',
        ]);
    }
}
