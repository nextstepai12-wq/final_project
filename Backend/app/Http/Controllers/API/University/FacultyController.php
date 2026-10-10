<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class FacultyController extends Controller
{
    #[OA\Get(
        path: '/api/university/faculties',
        operationId: 'getFaculties',
        summary: 'جلب قائمة كليات الجامعة',
        security: [['sanctum' => []]],
        tags: ['University - Faculties'],
        responses: [
            new OA\Response(response: 200, description: 'تم الجلب بنجاح'),
        ]
    )]
    public function index(): JsonResponse
    {
        $this->authorizeFacultyManagement();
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

    #[OA\Get(
        path: '/api/university/faculties/{id}',
        summary: 'Get faculty details',
        security: [['sanctum' => []]],
        tags: ['University - Faculties'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Faculty ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful operation'),
            new OA\Response(response: 404, description: 'Faculty not found'),
        ]
    )]
    public function show($id): JsonResponse
    {
        $this->authorizeFacultyManagement();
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

    #[OA\Post(
        path: '/api/university/faculties',
        summary: 'Create a new faculty',
        description: 'Store a new faculty record',
        security: [['sanctum' => []]],
        tags: ['University - Faculties'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Faculty of Computer Science'),
                    new OA\Property(property: 'description', type: 'string', example: 'Faculty specializing in Computing & IT'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Faculty created successfully'),
            new OA\Response(response: 422, description: 'Validation Error'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorizeFacultyManagement();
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

    #[OA\Put(
        path: '/api/university/faculties/{id}',
        summary: 'Update faculty',
        security: [['sanctum' => []]],
        tags: ['University - Faculties'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Faculty of Artificial Intelligence'),
                    new OA\Property(property: 'description', type: 'string', example: 'Updated description'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Faculty updated successfully'),
        ]
    )]
    public function update(Request $request, $id): JsonResponse
    {
        $this->authorizeFacultyManagement();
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

    #[OA\Delete(
        path: '/api/university/faculties/{id}',
        summary: 'Delete a faculty',
        security: [['sanctum' => []]],
        tags: ['University - Faculties'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Faculty deleted successfully'),
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $this->authorizeFacultyManagement();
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

    private function authorizeFacultyManagement(): void
    {
        $university = auth()->user()->university;

        abort_unless(
            $university && !$university->isCollege(),
            403,
            'إدارة الكليات غير متاحة لهذا النوع من المؤسسات.'
        );
    }
}
