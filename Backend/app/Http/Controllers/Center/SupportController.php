<?php

namespace App\Http\Controllers\Center;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Center\StoreSupportReplyRequest;
use App\Services\CenterAuditService;
use App\Services\CenterMetricsService;
use Symfony\Component\HttpFoundation\Response;
use App\Models\CenterSupportTicket;
use App\Models\CenterSupportMessage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SupportController extends CenterController
{
    use AuthorizesRequests;

    /**
     * عرض جميع طلبات الدعم الخاصة بالمركز الحالي.
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        $center = $this->center();
        $tickets = DB::table('center_support_tickets')
            ->where('center_id', $center->id)
            ->orderByDesc('updated_at')
            ->paginate(25)->withQueryString();
        $supportReviewQuery = DB::table('center_reviews')
            ->where('center_id', $center->id)
            ->whereNotNull('rating');
        $ticketQuery = DB::table('center_support_tickets')->where('center_id', $center->id);
        $openTicketCount = (clone $ticketQuery)->whereIn('status', ['open', 'in_progress', 'pending'])->count();
        $resolvedTicketCount = (clone $ticketQuery)->whereIn('status', ['resolved', 'closed'])->count();
        $supportReviewCount = $supportReviewQuery->count();
        $supportRating = $supportReviewCount > 0 ? round((float) $supportReviewQuery->avg('rating'), 2) : null;
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];
        $sidebarStudentCount = $metrics['students'];
        $sidebarCertificateCount = $metrics['certificates'];

        return response()->view('center.support', compact(
            'center',
            'tickets',
            'openTicketCount',
            'resolvedTicketCount',
            'supportReviewCount',
            'supportRating',
            'sidebarCourseCount',
            'sidebarStudentCount',
            'sidebarCertificateCount'
        ));
    }

    /**
     * إنشاء تذكرة دعم جديدة داخل المركز الجاري استخدامه.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'subject' => ['required'],
            'category' => ['nullable'],
            'priority' => ['nullable', 'in:normal,medium,high'],
            'message' => ['required'],
        ]);

        // نضيف التذكرة أولاً، ثم الرسالة الأولى الخاصة بها داخل المعاملة الواحدة.
        DB::transaction(function () use ($center, $validated): void {
            $ticketId = DB::table('center_support_tickets')->insertGetId([
                'center_id' => $center->id,
                'created_by' => auth()->id(),
                'subject' => $validated['subject'],
                'category' => $validated['category'] ?? null,
                'priority' => $validated['priority'] ?? 'normal',
                'status' => 'open',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('center_support_messages')->insert([
                'ticket_id' => $ticketId,
                'center_id' => $center->id,
                'user_id' => auth()->id(),
                'message' => $validated['message'],
                'is_internal' => false,
                'attachments' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            app(CenterAuditService::class)->log('support.created', null, [], [
                'ticket_id' => $ticketId,
                'subject' => $validated['subject'],
                'center_id' => $center->id,
            ]);
        });

        return back()->with('status', 'تم إنشاء تذكرة الدعم.');
    }

    public function reply(StoreSupportReplyRequest $request, int $ticketId): RedirectResponse
    {
        $center = $this->center();
        $ticket = CenterSupportTicket::query()->findOrFail($ticketId);
        // نمنع الرد على تذكرة مركز آخر عبر Policy قبل فتح المعاملة.
        $this->authorize('update', $ticket);

        DB::transaction(function () use ($request, $ticket): void {
            CenterSupportMessage::query()->create([
                'ticket_id' => $ticket->id,
                'center_id' => $ticket->center_id,
                'user_id' => auth()->id(),
                'message' => $request->validated('message'),
                'is_internal' => (bool) $request->validated('is_internal', false),
                'attachments' => $request->validated('attachments'),
            ]);
            $ticket->update([
                'status' => 'in_progress',
            ]);
            app(CenterAuditService::class)->log('support.replied', null, [], [
                'ticket_id' => $ticket->id,
                'message' => $request->validated('message'),
            ]);
        });

        return back()->with('status', 'تم تسجيل رد تذكرة الدعم.');
    }
}

/*
ملاحظات الصيانة:
- تم حفظ الرسائل داخل جدول مركزٍ خاص لتجنب الاعتماد على audit log فقط.
- تبقى المعاملة مضمونة في حالة فشل كتابة الرسالة أو تحديث الحالة.
- تم الحفاظ على سلوك الجودة الحالي دون لمس Blade أو ملفات الواجهة.
*/
