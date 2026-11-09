<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCenterAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_if(
            $user === null
                || ! in_array($user->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true)
                || $user->center_id === null,
            403,
            'حسابك غير مربوط بمركز صالح.'
        );

        return $next($request);
    }
}
