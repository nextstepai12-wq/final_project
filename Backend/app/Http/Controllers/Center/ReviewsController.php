<?php

namespace App\Http\Controllers\Center;

use App\Http\Requests\Center\StoreReviewResponseRequest;
use App\Services\CenterAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Services\CenterMetricsService;
use App\Models\CenterReview;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ReviewsController extends CenterController
{
    use AuthorizesRequests;
    public function __invoke(): Response
    {
        $center = $this->center();
        $reviews = DB::table('center_reviews as reviews')
            ->leftJoin('center_courses as courses', 'courses.id', '=', 'reviews.center_course_id')
            ->leftJoin('users', 'users.id', '=', 'reviews.user_id')
            ->where('reviews.center_id', $center->id)
            ->select(
                'reviews.*',
                'courses.title as course_title',
                'users.name as reviewer_name'
            )
            ->orderByDesc('reviews.created_at')
            ->get();

        $reviewCount = $reviews->count();
        $averageRating = $reviewCount > 0 ? round((float) $reviews->avg('rating'), 2) : null;
        $positiveReviewCount = $reviews->whereIn('rating', [4, 5])->count();
        $positiveRate = $reviewCount > 0 ? round(($positiveReviewCount / $reviewCount) * 100, 1) : null;
        $pendingReplyCount = $reviews->whereNull('response')->count();
        $ratingDistribution = collect([5, 4, 3, 2, 1])->mapWithKeys(function ($rating) use ($reviews, $reviewCount) {
            $count = $reviews->where('rating', $rating)->count();
            return [$rating => [
                'count' => $count,
                'percentage' => $reviewCount > 0 ? round(($count / $reviewCount) * 100, 1) : 0,
            ]];
        });
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];
        $sidebarStudentCount = $metrics['students'];
        $sidebarCertificateCount = $metrics['certificates'];

        return response()->view('center.reviews', compact(
            'center',
            'reviews',
            'reviewCount',
            'averageRating',
            'positiveReviewCount',
            'positiveRate',
            'pendingReplyCount',
            'ratingDistribution',
            'sidebarCourseCount',
            'sidebarStudentCount',
            'sidebarCertificateCount'
        ));
    }

    public function respond(StoreReviewResponseRequest $request, int $reviewId): RedirectResponse
    {
        $center = $this->center();
        $review = CenterReview::query()->findOrFail($reviewId);
        // نمنع الرد على تقييم مركز آخر عبر Policy بدلاً من فحص المركز اليدوي.
        $this->authorize('update', $review);
        DB::transaction(function () use ($request, $review, $center): void {
            $review->update([
                'response' => $request->validated('response'),
                'responded_at' => now(),
                'status' => 'responded',
            ]);
            app(CenterAuditService::class)->log('review.responded', null, [], [
                'review_id' => $review->id,
                'response' => $request->validated('response'),
                'center_id' => $center->id,
            ]);
        });

        return back()->with('status', 'تم حفظ الرد على التقييم.');
    }




    public function reply(Request $request, int $reviewId): RedirectResponse
{
    $center = $this->center();

    $data = $request->validate([
        'response' => ['required', 'string', 'max:2000'],
    ]);

    $updated = DB::table('center_reviews')
        ->where('id', $reviewId)
        ->where('center_id', $center->id)
        ->whereNull('response')
        ->update([
            'response'     => $data['response'],
            'responded_at' => now(),
            'updated_at'   => now(),
        ]);

    return back()->with('status', $updated
        ? 'تم نشر الرد الرسمي.'
        : 'تعذّر إضافة الرد: التقييم غير موجود أو تم الرد عليه مسبقاً.');
}
}
