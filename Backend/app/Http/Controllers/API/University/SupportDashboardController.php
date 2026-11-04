<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportDashboardController extends Controller
{
    /**
     * عرض التذاكر المرسلة للمستخدم الحالي.
     * لا يعرض المسودات.
     */
    public function index(Request $request): JsonResponse
    {
        $tickets = Ticket::where('user_id', $request->user()->id)
            ->whereIn('status', ['open', 'in-progress', 'closed'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($ticket) => $this->serializeTicket($ticket))
            ->values();

        return response()->json([
            'success' => true,
            'tickets' => $tickets,
            'meta' => [
                'total' => $tickets->count(),
            ],
        ]);
    }

    /**
     * إنشاء وإرسال تذكرة دعم جديدة.
     */
    public function store(
        Request $request,
        NotificationService $notificationService
    ): JsonResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:medium,urgent'],
        ]);

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        $notificationService->ticketCreated(
            $request->user()->university_id,
            $ticket->title
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلب الدعم بنجاح.',
            'ticket' => $this->serializeTicket($ticket),
        ], 201);
    }

    /**
     * حفظ طلب الدعم كمسودة.
     */
    public function draft(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:medium,urgent'],
        ]);

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ طلب الدعم كمسودة.',
            'ticket' => $this->serializeTicket($ticket),
        ], 201);
    }

    /**
     * جلب المسودات الخاصة بالمستخدم الحالي.
     */
    public function drafts(Request $request): JsonResponse
    {
        $drafts = Ticket::where('user_id', $request->user()->id)
            ->where('status', 'draft')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($ticket) => $this->serializeTicket($ticket))
            ->values();

        return response()->json([
            'success' => true,
            'drafts' => $drafts,
            'meta' => [
                'total' => $drafts->count(),
            ],
        ]);
    }

    /**
     * تحديث بيانات المسودة الاختيارية ثم إرسالها.
     *
     * يمكن للتطبيق إرسال حقل واحد أو أكثر من:
     * title, description, priority.
     *
     * الحقول التي لا تُرسل تبقى بقيمها السابقة.
     */
    public function send(
        Request $request,
        int $id,
        NotificationService $notificationService
    ): JsonResponse {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'priority' => ['sometimes', 'required', 'in:medium,urgent'],
        ]);

        // التأكد أن المسودة تخص المستخدم الحالي وما زالت مسودة.
        $ticket = Ticket::where('user_id', $request->user()->id)
            ->where('status', 'draft')
            ->findOrFail($id);

        // حفظ التعديلات وتحويل الحالة إلى open.
        $ticket->update(array_merge($validated, [
            'status' => 'open',
        ]));

        // إرسال إشعار بإنشاء التذكرة المرسلة.
        $notificationService->ticketSent(
            $request->user()->university_id,
            $ticket->title
        );

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال المسودة بنجاح.',
            'ticket' => $this->serializeTicket($ticket->fresh()),
        ]);
    }

    /**
     * إغلاق تذكرة تخص المستخدم الحالي.
     */
    public function close(Request $request, int $id): JsonResponse
    {
        $ticket = Ticket::where('user_id', $request->user()->id)
            ->whereIn('status', ['open', 'in-progress'])
            ->findOrFail($id);

        $ticket->update([
            'status' => 'closed',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إغلاق التذكرة بنجاح.',
            'ticket' => [
                'id' => $ticket->id,
                'status' => $ticket->status,
                'updated' => $ticket->updated_at?->format('Y-m-d\TH:i'),
            ],
        ]);
    }

    /**
     * توحيد شكل بيانات التذكرة في استجابات JSON.
     */
    private function serializeTicket(Ticket $ticket): array
    {
        return [
            'id' => $ticket->id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'created' => $ticket->created_at?->format('Y-m-d\TH:i'),
            'updated' => $ticket->updated_at?->format('Y-m-d\TH:i'),
        ];
    }
}
