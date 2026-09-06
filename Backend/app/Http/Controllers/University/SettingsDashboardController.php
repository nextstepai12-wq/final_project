<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\Faculty;
use Illuminate\Support\Facades\Auth;

class Settingsdashboardcontroller extends Controller
{
    /**
     * لوحة إعدادات الجامعة
     * GET /university/settings-dashboard
     */
    public function index()
    {
        $universityId = Auth::user()->university_id;

        // التأكد أن الحساب مربوط بجامعة
        abort_if(
            !$universityId,
            403,
            'حسابك غير مربوط بأي جامعة.'
        );

        // جلب الجامعة التابعة للحساب
        $university = University::findOrFail($universityId);

        // إحصائيات الجامعة
        $stats = [
            'majors_count' => Faculty::where('university_id', $universityId)
                ->withCount('majors')
                ->get()
                ->sum('majors_count'),
        ];

        return view(
            'university.settings-dashboard',
            compact('university', 'stats')
        );
    }
}
