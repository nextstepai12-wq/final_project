<?php

namespace App\Http\Controllers\API\UniversityAdmin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class NotificationController extends Controller
{
 /**
     * @OA\Get(
     *      path="/api/notifications",
     *      operationId="getNotifications",
     *      tags={"University - Notifications"},
     *      summary="جلب قائمة الإشعارات مع الفلاتر",
     *      security={{"sanctum":{}}},
     *      @OA\Parameter(name="category", in="query", required=false, @OA\Schema(type="string", example="programs")),
     *      @OA\Parameter(name="day", in="query", required=false, @OA\Schema(type="string", example="today")),
     *      @OA\Response(response=200, description="تم جلب الإشعارات بنجاح")
     * )
     */
    public function index(Request $request)
    {
        $universityId = $this->currentUniversityId($request);

        $validated = $request->validate([
            'category' => ['nullable', 'string', Rule::in(['all', 'unread', 'students', 'tickets', 'programs', 'system', 'team', 'billing'])],
            'day' => ['nullable', 'string', Rule::in(['today', 'yesterday', 'lastweek'])],
        ]);

        $category = $validated['category'] ?? 'all';
        $day = $validated['day'] ?? 'today';

        $query = Notification::query()->forUniversity($universityId);

        // "unread" مو تصنيف حقيقي، هو فلتر على is_read
        if ($category === 'unread') {
            $query->unread();
        } else {
            $query->category($category);
        }

        $notifications = $query
            ->day($day)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Notification $n) => $this->formatNotification($n));

        return response()->json([
            'data' => $notifications,
            'meta' => [
                'total' => Notification::forUniversity($universityId)->count(),
                'unread_count' => Notification::forUniversity($universityId)->unread()->count(),
            ],
        ]);
    }
//////////////////////////////////////////////////////////////////////////////////////////////////////////




    /**
     * @OA\Post(
     *      path="/api/notifications/mark-all-read",
     *      operationId="markAllNotificationsAsRead",
     *      tags={"University - Notifications"},
     *      summary="تحديد جميع الإشعارات كمقروءة",
     *      security={{"sanctum":{}}},
     *      @OA\Response(response=200, description="تم تحديد الكل كمقروء بنجاح")
     * )
     */

    public function markAllRead(Request $request)
    {
        $universityId = $this->currentUniversityId($request);

        Notification::forUniversity($universityId)
            ->unread()
            ->update(['is_read' => true]);

        return response()->json([
            'message' => 'تم تحديد جميع الإشعارات كمقروءة',
            'unread_count' => 0,
        ]);
    }
//////////////////////////////////////////////////////////////////////////////////////////////////////////




    /**
     * @OA\Post(
     *      path="/api/notifications/{notification}/read",
     *      operationId="markNotificationAsRead",
     *      tags={"University - Notifications"},
     *      summary="تحديد إشعار فردي كمقروء",
     *      security={{"sanctum":{}}},
     *      @OA\Parameter(name="notification", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(response=200, description="تم تحديد الإشعار كمقروء")
     * )
     */
    public function markRead(Request $request, Notification $notification)
    {
        $this->authorizeUniversity($request, $notification->university_id);

        $notification->update(['is_read' => true]);

        return response()->json([
            'data' => $this->formatNotification($notification->fresh()),
        ]);
    }
//////////////////////////////////////////////////////////////////////////////////////////////////////////





    /**
     * @OA\Get(
     *      path="/api/notification-preferences",
     *      operationId="getNotificationPreferences",
     *      tags={"University - Notifications"},
     *      summary="جلب تفضيلات الإشعارات للجامعة",
     *      security={{"sanctum":{}}},
     *      @OA\Response(response=200, description="تم جلب التفضيلات بنجاح")
     * )
     */
    public function getPreferences(Request $request)
    {
        $universityId = $this->currentUniversityId($request);

        $prefs = NotificationPreference::firstOrCreate(
            ['university_id' => $universityId]
        );

        return response()->json(['data' => $prefs]);
    }


    ////////////////////////////////////////////////////////
/**
     * @OA\Put(
     *      path="/api/notification-preferences",
     *      operationId="updateNotificationPreferences",
     *      tags={"University - Notifications"},
     *      summary="تحديث وحفظ تفضيلات الإشعارات",
     *      security={{"sanctum":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              @OA\Property(property="students_recommendations", type="boolean", example=true),
     *              @OA\Property(property="tickets", type="boolean", example=true),
     *              @OA\Property(property="programs", type="boolean", example=true),
     *              @OA\Property(property="team", type="boolean", example=false),
     *              @OA\Property(property="billing", type="boolean", example=true),
     *              @OA\Property(property="weekly_summary", type="boolean", example=true)
     *          )
     *      ),
     *      @OA\Response(response=200, description="تم تحديث التفضيلات بنجاح")
     * )
     */
    public function updatePreferences(Request $request)
    {
        $universityId = $this->currentUniversityId($request);

        $validated = $request->validate([
            'students_recommendations' => ['required', 'boolean'],
            'tickets' => ['required', 'boolean'],
            'programs' => ['required', 'boolean'],
            'team' => ['required', 'boolean'],
            'billing' => ['required', 'boolean'],
            'weekly_summary' => ['required', 'boolean'],
        ]);

        $prefs = NotificationPreference::updateOrCreate(
            ['university_id' => $universityId],
            $validated
        );

        return response()->json([
            'message' => 'تم حفظ التفضيلات بنجاح',
            'data' => $prefs,
        ]);
    }

    // ================= Helpers =================

    private function formatNotification(Notification $n): array
    {
        return [
            'id' => $n->id,
            'category' => $n->category,
            'title' => $n->title,
            'description' => $n->description,
            'is_read' => $n->is_read,
            'time' => $n->created_at->diffForHumans(), // "قبل 25 دقيقة" جاهزة تلقائياً
            'created_at' => $n->created_at->toIso8601String(),
        ];
    }

    /**
     * بيجيب university_id تبع المستخدم المسجّل دخوله حالياً.
     * عدّليها حسب شكل علاقة المستخدم بالجامعة عندك (مثلاً Auth::user()->university_id
     * أو عن طريق جدول pivot لو في أكثر من أدمن لنفس الجامعة).
     */
    private function currentUniversityId(Request $request): int
    {
        return Auth::user()->university_id;
    }

    private function authorizeUniversity(Request $request, int $ownerUniversityId): void
    {
        abort_unless($this->currentUniversityId($request) === $ownerUniversityId, 403);
    }
}
