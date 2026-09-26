<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportDashboardController extends Controller
{
    /**
     * صفحة الدعم
     * نعرض فقط التذاكر المرسلة، وليس المسودات.
     */
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->whereIn('status', ['open', 'in-progress', 'closed'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($t) {
                return [
                    'id'          => $t->id,
                    'title'       => $t->title,
                    'description' => $t->description,
                    'priority'    => $t->priority,
                    'status'      => $t->status,
                    'created'     => optional($t->created_at)->format('Y-m-d\TH:i'),
                    'updated'     => optional($t->updated_at)->format('Y-m-d\TH:i'),
                ];
            });

        return view('university.support', compact('tickets'));
    }

    /**
     * إرسال تذكرة جديدة.
     */
    public function store(
        Request $request,
        NotificationService $notificationService
    ) {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:medium,urgent',
        ]);

        $ticket = Ticket::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'priority'    => $validated['priority'],
            'status'      => 'open',
        ]);

        // إنشاء إشعار عند إنشاء تذكرة دعم جديدة
        $notificationService->ticketCreated(
            Auth::user()->university_id,
            $ticket->title
        );

        return response()->json([
            'success' => true,
            'ticket'  => [
                'id'          => $ticket->id,
                'title'       => $ticket->title,
                'description' => $ticket->description,
                'priority'    => $ticket->priority,
                'status'      => $ticket->status,
                'created'     => $ticket->created_at->format('Y-m-d\TH:i'),
                'updated'     => $ticket->updated_at->format('Y-m-d\TH:i'),
            ],
        ]);
    }

    /**
     * حفظ التذكرة كمسودة.
     */
    public function draft(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:medium,urgent',
        ]);

        $ticket = Ticket::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'priority'    => $validated['priority'],
            'status'      => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'ticket'  => [
                'id'          => $ticket->id,
                'title'       => $ticket->title,
                'description' => $ticket->description,
                'priority'    => $ticket->priority,
                'status'      => $ticket->status,
                'created'     => $ticket->created_at->format('Y-m-d\TH:i'),
                'updated'     => $ticket->updated_at->format('Y-m-d\TH:i'),
            ],
        ]);
    }

    /**
     * جلب المسودات المحفوظة للمستخدم الحالي.
     */
    public function drafts()
    {
        $drafts = Ticket::where('user_id', Auth::id())
            ->where('status', 'draft')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($t) {
                return [
                    'id'          => $t->id,
                    'title'       => $t->title,
                    'description' => $t->description,
                    'priority'    => $t->priority,
                    'status'      => $t->status,
                    'created'     => optional($t->created_at)->format('Y-m-d\TH:i'),
                    'updated'     => optional($t->updated_at)->format('Y-m-d\TH:i'),
                ];
            });

        return response()->json([
            'success' => true,
            'drafts'  => $drafts,
        ]);
    }

    /**
     * إرسال مسودة موجودة وتحويلها إلى تذكرة مفتوحة.
     */
    public function send(
        $id,
        NotificationService $notificationService
    ) {
        $ticket = Ticket::where('user_id', Auth::id())
            ->where('status', 'draft')
            ->findOrFail($id);

        $ticket->update([
            'status' => 'open',
        ]);

        // إنشاء إشعار عند إرسال المسودة وتحويلها إلى تذكرة مفتوحة
        $notificationService->ticketSent(
            Auth::user()->university_id,
            $ticket->title
        );

        return response()->json([
            'success' => true,
            'ticket'  => [
                'id'          => $ticket->id,
                'title'       => $ticket->title,
                'description' => $ticket->description,
                'priority'    => $ticket->priority,
                'status'      => $ticket->status,
                'created'     => $ticket->created_at->format('Y-m-d\TH:i'),
                'updated'     => $ticket->updated_at->format('Y-m-d\TH:i'),
            ],
        ]);
    }

    /**
     * إغلاق التذكرة.
     */
    public function close($id)
    {
        $ticket = Ticket::where('user_id', Auth::id())
            ->whereIn('status', ['open', 'in-progress'])
            ->findOrFail($id);

        $ticket->update([
            'status' => 'closed',
        ]);

        return response()->json([
            'success' => true,
            'ticket'  => [
                'id'      => $ticket->id,
                'status'  => $ticket->status,
                'updated' => $ticket->updated_at->format('Y-m-d\TH:i'),
            ],
        ]);
    }
}

