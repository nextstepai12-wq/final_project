<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScholarshipAdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. التأكد من تسجيل الدخول
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // 2. التحقق من الدور: يُسمح فقط لأدمن المنح (scholarship_admin) أو الأدمن العام (admin)
        if (!in_array(auth()->user()->role, ['scholarship_admin', 'admin'], true)) {
            abort(403, 'عذراً! غير مصرح لك بالوصول إلى لوحة إدارة المنح الدراسية.');
        }

        return $next($request);
    }
}