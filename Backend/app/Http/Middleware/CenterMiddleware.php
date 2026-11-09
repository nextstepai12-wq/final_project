<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CenterMiddleware
{
    /** معالجة الطلب والتحقق من ارتباط الحساب بمركز مسموح له بالدخول. */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (! in_array(auth()->user()->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true)) {
            abort(403, 'انت غير مصرح للدخول');
        }

        // حماية إضافية: حساب بـ role=center بدون center_id يعني إعداد
        // ناقص من الأدمن (نسي يربطه بمركز) — نمنعه فورًا بدل ما يوصل لأي بيانات
        // ويفشل لاحقًا بصمت أو بخطأ SQL غامض عند فحص Policies.
        if (is_null(auth()->user()->center_id)) {
            abort(403, 'حسابك غير مربوط بأي مركز بعد. تواصل مع الإدارة.');
        }

        return $next($request);
    }
}
