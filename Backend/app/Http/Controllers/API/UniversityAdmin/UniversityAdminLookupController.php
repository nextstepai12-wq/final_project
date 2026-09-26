<?php

namespace App\Http\Controllers\API\UniversityAdmin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Deanship;
use App\Models\Major;
use Illuminate\Http\Request;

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


        /**
     * @OA\Get(
     *      path="/api/university-admin/lookup/faculties",
     *      operationId="lookupFaculties",
     *      tags={"University Admin - Lookups"},
     *      summary="قائمة الكليات للاختيار السريع",
     *      security={{"sanctum":{}}},
     *      @OA\Response(response=200, description="تم الجلب بنجاح")
     * )
     */
    public function faculties()
    {
        return response()->json([
            'status' => 'success',
            'data'   => Faculty::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    // عمادات كلية محددة (?faculty_id=)

      /**
     * @OA\Get(
     *      path="/api/university-admin/lookup/deanships",
     *      operationId="lookupDeanships",
     *      tags={"University Admin - Lookups"},
     *      summary="قائمة العمادات للاختيار السريع",
     *      security={{"sanctum":{}}},
     *      @OA\Response(response=200, description="تم الجلب بنجاح")
     * )
     */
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
      /**
     * @OA\Get(
     *      path="/api/university-admin/lookup/majors",
     *      operationId="lookupMajors",
     *      tags={"University Admin - Lookups"},
     *      summary="قائمة التخصصات للاختيار السريع",
     *      security={{"sanctum":{}}},
     *      @OA\Response(response=200, description="تم الجلب بنجاح")
     * )
     */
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
