<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserNotificationController extends Controller
{
    /** صفحة كل الإشعارات */
 public function index(Request $request)
{
    $user  = $request->user();
    $query = UserNotification::forUser($user->id);

    $items = (clone $query)->latest()->paginate(15);

    $unreadCount = (clone $query)->unread()->count();

    // إحصائيات الـ hero من meta
    $topMatch = (clone $query)->where('category', 'ai')->get()
        ->map(fn ($n) => (int) ($n->meta['match'] ?? 0))
        ->max() ?? 0;

    $criticalCount = (clone $query)->unread()->where('category', 'deadline')->count();

    return view('student.notifications', compact('items', 'unreadCount', 'topMatch', 'criticalCount'));
}

    /** بيانات الجرس (آخر 5 + العدد) - للـ AJAX */
    public function latest(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        return response()->json([
            'unread_count' => UserNotification::forUser($userId)->unread()->count(),
            'items' => UserNotification::forUser($userId)->latest()->take(5)->get()
                ->map(fn ($n) => [
                    'id'       => $n->id,
                    'category' => $n->category,
                    'title'    => $n->title,
                    'description' => $n->description,
                    'is_read'  => $n->isRead(),
                    'time'     => $n->created_at->diffForHumans(),
                    'url'      => route('notifications.read', $n->id),
                ]),
        ]);
    }

    /** فتح إشعار: يعلّمه مقروء ويحوّل للرابط */
public function read(Request $request, UserNotification $userNotification)
{
    abort_unless($userNotification->user_id === $request->user()->id, 404);

    $userNotification->markAsRead();

    return redirect($userNotification->url ?: url('/'));
}


    /** تعليم إشعار واحد كمقروء بدون تحويل */
public function markRead(Request $request, UserNotification $userNotification)
{
    abort_unless($userNotification->user_id === $request->user()->id, 404);

    $userNotification->markAsRead();

    return $request->expectsJson()
        ? response()->json(['ok' => true])
        : back();
}



    /** تعليم الكل كمقروء */
    public function readAll(Request $request)
    {
        UserNotification::forUser($request->user()->id)
            ->unread()
            ->update(['read_at' => now()]);

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    /** حذف إشعار */
public function destroy(Request $request, UserNotification $userNotification)
{
    abort_unless($userNotification->user_id === $request->user()->id, 404);

    $userNotification->delete();

    return $request->expectsJson()
        ? response()->json(['ok' => true])
        : back();
}
    /** حذف كل المقروءة */
    public function clearRead(Request $request)
    {
        UserNotification::forUser($request->user()->id)
            ->whereNotNull('read_at')
            ->delete();

        return back();
    }
}
