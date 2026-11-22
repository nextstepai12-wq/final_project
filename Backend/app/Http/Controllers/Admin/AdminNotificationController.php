<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        // جلب الإشعارات الفعلية للمشرف المسجل
        $notifications = UserNotification::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        $unreadCount = UserNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return view('admin.admin-notifications', compact('notifications', 'unreadCount'));
    }

    public function markAllAsRead()
    {
        UserNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'تم تحديد جميع الإشعارات كمقروءة');
    }
}