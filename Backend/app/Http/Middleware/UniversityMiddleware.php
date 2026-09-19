<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UniversityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
<<<<<<< HEAD
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== "university") {
            abort(403, 'انت غير مصرح للدخول');
        }

        // حماية إضافية: حساب بـrole=university بدون university_id يعني إعداد
        // ناقص من الأدمن (نسي يربطه بجامعة) — نمنعه فورًا بدل ما يوصل لأي بيانات
        // ويفشل لاحقًا بصمت أو بخطأ SQL غامض عند فحص Policies.
        if (is_null(auth()->user()->university_id)) {
            abort(403, 'حسابك غير مربوط بأي جامعة بعد. تواصل مع الإدارة.');
        }

        return $next($request);
    }
}
=======
          if(!auth()->check()){
            return redirect()->route('login');
        }
        if(auth()->user()->role !== "university"){
            abort(403, 'انت غير مصرح للدخول');
        }
        return $next($request);
    }
}
>>>>>>> e8174b7d2c9cd5c22fcb83c71454669583db3c8d
