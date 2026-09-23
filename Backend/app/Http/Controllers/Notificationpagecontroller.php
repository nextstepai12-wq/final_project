<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationPageController extends Controller
{
    /**
     * بيرجع صفحة Blade بس (الهيكل/الشل) — البيانات نفسها
     * بتنجلب من عند الفرونت عن طريق fetch على NotificationController
     * (نفس الـ API endpoints يلي بيستخدمها الـ Flutter).
     *
     * ما في داعي تمرري بيانات إشعارات من هون، خليها مسؤولية الـ API بس
     * حتى ما يصير عندك نفس المنطق مكرر بمكانين.
     */
    public function show()
    {
        // عدّلي المسار حسب مكان الـ Blade view عندكم
        return view('university.notifications', [
            'unreadBadgeInitial' => Notification::forUniversity(Auth::user()->university_id)
                ->unread()
                ->count(),
            // ↑ هاد الرقم بس (تاع البادج بالسايدبار وقت أول تحميل للصفحة)
            // منمرره جاهز حتى الصفحة ما تطلع فاضية أول ثانية قبل ما الـ JS يجيب البيانات.
            // الباقي (لستة الإشعارات نفسها) بيجي عن طريق fetch.
        ]);
    }
}
