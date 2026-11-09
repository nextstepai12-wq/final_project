<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

abstract class CenterController extends Controller
{
    protected function center()
    {
        $center = Auth::user()->center;

        if ($center === null) {
            abort(403, 'حسابك غير مربوط بأي مركز بعد. تواصل مع الإدارة.');
        }

        return $center;
    }
}
