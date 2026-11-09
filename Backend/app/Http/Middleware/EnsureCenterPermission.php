<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware: التحقق من صلاحية المستخدم داخل المركز قبل تنفيذ Route.
 */
class EnsureCenterPermission
{
    /**
     * الهدف: التحقق من الصلاحية، وإلا 403
     * المدخلات: Request + اسم الصلاحية (pass-through)
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string  $permission
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        if (!auth()->check()) {
            abort(401, 'غير مصرح');
        }

        if (!auth()->user()->hasCenterPermission($permission)) {
            abort(403, 'لا تملك صلاحية لتنفيذ هذه العملية');
        }

        return $next($request);
    }
}

/*
ملاحظات الصيانة:
- وسيط حماية خاص بمسارات المركز يفحص إذا كان المستخدم يمتلك الصلاحية المحددة.
- في حال عدم توفر الصلاحية يتم إرجاع استجابة 403 Forbidden.
*/
