<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use App\Services\CenterMetricsService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PromotionsController extends CenterController
{
    use AuthorizesRequests;
    public function __invoke(): Response
    {
        $center = $this->center();
        $promotions = DB::table('center_promotions')
            ->leftJoin('center_courses', 'center_courses.id', '=', 'center_promotions.center_course_id')
            ->where('center_promotions.center_id', $center->id)
            ->select('center_promotions.*', 'center_courses.title as course_title')
            ->orderByDesc('center_promotions.created_at')
            ->paginate(25)->withQueryString();
        $promotionCount = $promotions->total();
        $activePromotionCount = DB::table('center_promotions')
            ->where('center_id', $center->id)->where('status', 'active')->count();
        // نستدعي خدمة الإحصاءات الموحدة بدل تكرار استعلامات السايدبار.
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];

        return response()->view('center.promotions', compact(
            'center',
            'promotions',
            'promotionCount',
            'activePromotionCount',
            'sidebarCourseCount'
        ));
    }
}
