<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Services\MajorService;
use Illuminate\Http\Request;

/**
 * ==============================================================================
 * MajorController (API — University Panel)
 * ==============================================================================
 * خاص بحساب الجامعة نفسها (auth:sanctum + university_id تبعها فقط).
 * مختلف عن API\UniversityAdmin\* اللي بتشوف بيانات كل الجامعات من لوحة الإدارة.
 * ==============================================================================
 */
class MajorController extends Controller
{
    public function __construct(private readonly MajorService $majorService) {}

    public function index(Request $request)
    {
        $universityId = auth()->user()->university_id;

        $majors = Major::with(['deanship'])
            ->whereHas('deanship', fn ($q) => $q->where('university_id', $universityId))
            ->latest()
            ->get();

        return response()->json(['status' => 'success', 'data' => $majors]);
    }

    public function show($id)
    {
        $universityId = auth()->user()->university_id;

        $major = Major::with(['deanship'])
            ->whereHas('deanship', fn ($q) => $q->where('university_id', $universityId))
            ->findOrFail($id);

        return response()->json(['status' => 'success', 'data' => $major]);
    }

    public function store(Request $request)
    {
        try {
            $major = $this->majorService->create($request);

            return response()->json([
                'status'  => 'success',
                'message' => 'تم إضافة التخصص بنجاح.',
                'data'    => $major,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->errors(),
            ], 422);
        }
    }
}
