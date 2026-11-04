<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use App\Models\Faculty;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
class DeanshipController extends Controller
{

#[OA\Get(
  path: '/api/university/deanships',
   operationId: 'getDeanships',
   tags: ['University - Deanships'],
    summary: 'جلب قائمة عمادات الجامعة',
  security: [['sanctum' => []]],
   responses: [
       new OA\Response(
          response: 200,
           description: 'تم الجلب بنجاح'
        ),
        new OA\Response(
            response: 401,
            description: 'غير مصرح - يلزم تسجيل الدخول',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
        new OA\Response(
            response: 403,
            description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
   ]
)]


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


#[OA\Get(
    path: '/api/university/deanships/{id}',
    operationId: 'getDeanshipById',
    tags: ['University - Deanships'],
    summary: 'عرض تفاصيل عمادة محددة',
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'id',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم بنجاح'
        ),
        new OA\Response(
            response: 401,
            description: 'غير مصرح - يلزم تسجيل الدخول',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
        new OA\Response(
            response: 403,
            description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
    ]
)]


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


#[OA\Post(
    path: '/api/university/deanships',
    operationId: 'createDeanship',
    tags: ['University - Deanships'],
    summary: 'إنشاء عمادة جديدة',
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name'],
            properties: [
                new OA\Property(
                    property: 'name',
                    type: 'string',
                    example: 'عمادة القبول والتسجيل'
                ),
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 201,
            description: 'تمت إضافة العمادة بنجاح'
        ),
        new OA\Response(
            response: 401,
            description: 'غير مصرح - يلزم تسجيل الدخول',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
        new OA\Response(
            response: 403,
            description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
    ]
)]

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

#[OA\Put(
    path: '/api/university/deanships/{id}',
    operationId: 'updateDeanship',
    tags: ['University - Deanships'],
    summary: 'تعديل بيانات عمادة',
    security: [['sanctum' => []]],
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
                new OA\Property(
                    property: 'name',
                    type: 'string',
                    example: 'عمادة شؤون الطلبة'
                ),
            ]
        )
    ),
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم التحديث بنجاح'
        ),
        new OA\Response(
            response: 401,
            description: 'غير مصرح - يلزم تسجيل الدخول',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
        new OA\Response(
            response: 403,
            description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
    ]
)]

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



#[OA\Delete(
    path: '/api/university/deanships/{id}',
    operationId: 'deleteDeanship',
    tags: ['University - Deanships'],
    summary: 'حذف عمادة',
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'id',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم الحذف بنجاح'
        ),
        new OA\Response(
            response: 401,
            description: 'غير مصرح - يلزم تسجيل الدخول',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
        new OA\Response(
            response: 403,
            description: 'غير مصرح - يتطلب دور الجامعة وصلاحية إدارة المحتوى',
            content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
        ),
    ]
)]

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
