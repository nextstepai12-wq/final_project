<?php

namespace App\Http\Controllers\API\Center;

use App\Http\Controllers\Controller;
use App\Services\CourseDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseDashboardApiController extends Controller
{
    /**
     * الهدف: إرجاع لوحة دورة بصيغة JSON للمستخدم المرتبط بالمركز.
     * المدخلات: طلب المصادقة ورقم الدورة وخدمة المؤشرات.
     * المخرجات: استجابة JSON.
     */
    public function show(Request $request, int $courseId, CourseDashboardService $service): JsonResponse
    {
        abort_if($request->user()->role !== 'center' || $request->user()->center_id === null, 403);

        return response()->json($service->forCourse($courseId, (int) $request->user()->center_id));
    }
}
