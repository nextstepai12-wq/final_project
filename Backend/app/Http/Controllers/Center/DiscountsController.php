<?php

namespace App\Http\Controllers\Center;

use App\Models\CenterDiscount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CenterAuditService;
use Symfony\Component\HttpFoundation\Response;
use App\Services\CenterMetricsService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DiscountsController extends CenterController
{
    use AuthorizesRequests;

    /**
     * عرض قائمة الخصومات الخاصة بالمركز الحالي.
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        $center = $this->center();
        $discounts = DB::table('center_discounts')
            ->leftJoin('center_courses', 'center_courses.id', '=', 'center_discounts.center_course_id')
            ->where('center_discounts.center_id', $center->id)
            ->select('center_discounts.*', 'center_courses.title as course_title')
            ->orderByDesc('center_discounts.created_at')
            ->paginate(25)->withQueryString();
        $discountQuery = DB::table('center_discounts')->where('center_id', $center->id);
        $discountCount = $discounts->total();
        $activeDiscountCount = (clone $discountQuery)->where('is_active', true)->count();
        $discountUsageCount = (clone $discountQuery)->sum('usage_count');
        $averageDiscountAmount = $discountCount > 0 ? round((float) (clone $discountQuery)->avg('amount'), 2) : null;
        // نستدعي خدمة الإحصاءات الموحدة بدل تكرار استعلامات السايدبار.
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];

        return response()->view('center.discounts', compact(
            'center',
            'discounts',
            'discountCount',
            'activeDiscountCount',
            'discountUsageCount',
            'averageDiscountAmount',
            'sidebarCourseCount'
        ));
    }

    /**
     * إنشاء خصم جديد داخل المركز الحالي.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'code' => ['required', 'unique:center_discounts,code'],
            'type' => ['required', 'in:percentage,fixed'],
            'amount' => ['required', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer'],
            'ends_at' => ['nullable', 'date'],
            'center_course_id' => ['nullable', 'exists:center_courses,id'],
        ]);

        // نضيف الخصم مع ربطه مباشرةً بالمركز الحالي.
        $discountId = DB::table('center_discounts')->insertGetId([
            'center_id' => $center->id,
            'code' => $validated['code'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'usage_limit' => $validated['usage_limit'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'center_course_id' => $validated['center_course_id'] ?? null,
            'is_active' => true,
            'usage_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // نقوم بتسجيل النشاط للتتبع والرقابة.
        app(CenterAuditService::class)->log('discount.created', null, [], ['discount_id' => $discountId, 'center_id' => $center->id]);

        return back()->with('status', 'تم إنشاء الخصم.');
    }

    public function destroy(int $discountId): RedirectResponse
    {
        $center = $this->center();
        $discount = CenterDiscount::query()->findOrFail($discountId);
        // نتحقق من ملكية الخصم عبر Policy قبل حذفه.
        $this->authorize('delete', $discount);
        DB::transaction(function () use ($discountId, $center): void {
            CenterDiscount::query()->whereKey($discountId)->delete();
            app(CenterAuditService::class)->log('discount.deleted', null, [], ['discount_id' => $discountId]);
        });
        return back()->with('status', 'تم حذف الخصم.');
    }
}

/*
ملاحظات الصيانة:
- تم تقييد إنشاء الخصومات ونسخها داخل المركز الحالي فقط.
- كل عملية حذف أو إنشاء تُسجل عبر CenterAuditService.
- لا يتم استخدام أي service أو policy جديد خارج النطاق المحدد.
*/
