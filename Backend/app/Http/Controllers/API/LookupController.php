<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AcademicInterest;

use App\Models\HighSchoolBranch;
use App\Models\University;
use App\Models\Major;
use OpenApi\Attributes as OA;
class LookupController extends Controller
{





#[OA\Get(
    path: '/api/lookups/branches',
    operationId: 'getHighSchoolBranches',
    tags: ['Lookups'],
    summary: 'جلب جميع فروع الثانوية العامة الفعالة',
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم جلب الفروع بنجاح'
        ),
    ]
)]

    /**
     * جلب جميع فروع الثانوية العامة الفعالة
     */
    public function branches()
    {
        $branches = HighSchoolBranch::select('id', 'name')
            ->where('is_active', true)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $branches
        ]);
    }

    /**
     * جلب قائمة الجامعات المتاحة
     */


#[OA\Get(
    path: '/api/lookups/universities',
    operationId: 'getUniversities',
    tags: ['Lookups'],
    summary: 'جلب قائمة الجامعات المتاحة',
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم جلب الجامعات بنجاح'
        ),
    ]
)]

    public function universities()
    {
        $universities = University::select('id', 'name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $universities
        ]);
    }

    /**
     * جلب التخصصات المتاحة لجامعة محددة
     */


#[OA\Get(
    path: '/api/lookups/universities/{id}/majors',
    operationId: 'getUniversityMajors',
    tags: ['Lookups'],
    summary: 'جلب التخصصات المتاحة لجامعة محددة',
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
            description: 'تم جلب التخصصات بنجاح'
        ),
        new OA\Response(
            response: 404,
            description: 'الجامعة غير موجودة'
        ),
    ]
)]

  public function universityMajors($id)
{
    $university = University::find($id);

    if (!$university) {
        return response()->json([
            'status' => 'error',
            'message' => 'الجامعة غير موجودة'
        ], 404);
    }

    $majors = Major::select('majors.id', 'majors.title')
        ->whereHas('deanshipFaculty', function ($query) use ($id) {
            $query->where('university_id', $id);
        })
        ->get();

    return response()->json([
        'status' => 'success',
        'data' => $majors
    ]);
}


    /**
 * جلب قائمة الميول/المجالات الأكاديمية الفعالة
 */



#[OA\Get(
    path: '/api/lookups/inclinations',
    operationId: 'getAcademicInclinations',
    tags: ['Lookups'],
    summary: 'جلب قائمة الميول والمجالات الأكاديمية الفعالة',
    responses: [
        new OA\Response(
            response: 200,
            description: 'تم جلب الميول الأكاديمية بنجاح'
        ),
    ]
)]

public function inclinations()
{
    $inclinations = AcademicInterest::select('id', 'name', 'description')
        ->where('is_active', true)
        ->get();

    return response()->json([
        'status' => 'success',
        'data' => $inclinations
    ]);
}

}

