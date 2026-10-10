<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Major;

class Settingsdashboardcontroller extends Controller
{
    use ResolvesInstitution;

    /**
     * لوحة إعدادات الجامعة
     * GET /university/settings-dashboard
     */
    public function index()
    {
        $user = auth()->user();
        abort_unless(
            $user->hasPermission('manage-general-settings')
                || $user->hasPermission('manage-academic-content')
                || $user->hasPermission('manage-team'),
            403
        );

        [$university] = $this->institution();

        $stats = [
            'majors_count' => Major::whereHas(
                'deanship',
                fn ($query) => $query->where('university_id', $university->id)
            )->count(),
        ];

        return view(
            'university.settings-dashboard',
            compact('university', 'stats')
        );
    }
}
