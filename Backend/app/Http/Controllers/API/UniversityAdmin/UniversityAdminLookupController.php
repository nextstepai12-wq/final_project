<?php

namespace App\Http\Controllers\API\UniversityAdmin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Deanship;
use App\Models\Major;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
/**
 * ==============================================================================
 * UniversityAdminLookupController
 * ==============================================================================
 * الوظيفة: تغذية الفلتر المتسلسل (كلية → عمادة → تخصص) بمودال صفحة الطلاب.
 * ملاحظة: منفصل عن App\Http\Controllers\API\LookupController الموجود مسبقًا
 * (هداك خاص بصفحات التسجيل العامة، وهاد خاص بلوحة تحكم الإدارة).
 * ==============================================================================
 */
class UniversityAdminLookupController extends Controller
{
    // كل الكليات



#[OA\Get(
    path: '/api/university-admin/lookup/faculties',
    operationId: 'lookupFaculties',
    tags: ['University Admin - Lookups'],
    summary: 'قائمة الكليات للاختيار السريع',
    security: [['sanctum' => []]],
    responses: [
    new OA\Response(
        response: 200,
        description: 'تم الجلب بنجاح'
    ),
    new OA\Response(
        response: 401,
        description: 'غير مصرح - يلزم تسجيل الدخول',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
    new OA\Response(
        response: 403,
        description: 'غير مصرح - يتطلب صلاحية إدارة النظام',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
]
)]

    public function faculties()
    {
        return response()->json([
            'status' => 'success',
            'data'   => Faculty::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    // عمادات كلية محددة (?faculty_id=)


#[OA\Get(
    path: '/api/university-admin/lookup/deanships',
    operationId: 'lookupDeanships',
    tags: ['University Admin - Lookups'],
    summary: 'قائمة العمادات للاختيار السريع',
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'faculty_id',
            in: 'query',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
   responses: [
    new OA\Response(
        response: 200,
        description: 'تم الجلب بنجاح'
    ),
    new OA\Response(
        response: 401,
        description: 'غير مصرح - يلزم تسجيل الدخول',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
    new OA\Response(
        response: 403,
        description: 'غير مصرح - يتطلب صلاحية إدارة النظام',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
    new OA\Response(
        response: 422,
        description: 'بيانات التحقق غير صحيحة'
    ),
]
)]

    public function deanships(Request $request)
    {
        $request->validate(['faculty_id' => ['required', 'exists:faculties,id']]);

        $deanships = Deanship::where('faculty_id', $request->faculty_id)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json(['status' => 'success', 'data' => $deanships]);
    }

    // تخصصات عمادة محددة (?deanship_id=)

#[OA\Get(
    path: '/api/university-admin/lookup/majors',
    operationId: 'lookupMajors',
    tags: ['University Admin - Lookups'],
    summary: 'قائمة التخصصات للاختيار السريع',
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'deanship_id',
            in: 'query',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
   responses: [
    new OA\Response(
        response: 200,
        description: 'تم الجلب بنجاح'
    ),
    new OA\Response(
        response: 401,
        description: 'غير مصرح - يلزم تسجيل الدخول',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
    new OA\Response(
        response: 403,
        description: 'غير مصرح - يتطلب صلاحية إدارة النظام',
        content: new OA\JsonContent(
            ref: '#/components/schemas/ApiErrorResponse'
        )
    ),
    new OA\Response(
        response: 422,
        description: 'بيانات التحقق غير صحيحة'
    ),
]
)]

    public function majors(Request $request)
    {
        $request->validate(['deanship_id' => ['required', 'exists:deanships,id']]);

        $majors = Major::where('deanship_id', $request->deanship_id)
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return response()->json(['status' => 'success', 'data' => $majors]);
    }
}
