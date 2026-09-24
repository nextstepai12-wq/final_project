<?php

namespace App\Http\Controllers\Center;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CenterDashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $center = $user->center; // بيانات المركز التابع له

        return view('center.dashboard', compact('center'));
    }
}
