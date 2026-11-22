<?php

namespace App\Services;


use Carbon\Carbon;

class WorkshopPhase
{
    /** upcoming | ongoing | ended */
    public static function of(object $w): string
    {
        $start = Carbon::parse($w->starts_at);
        // إذا ما في ends_at، بتنتهي بنهاية يوم البداية
        $end = $w->ends_at ? Carbon::parse($w->ends_at) : $start->copy()->endOfDay();

        if (now()->gt($end))    return 'ended';
        if (now()->gte($start)) return 'ongoing';
        return 'upcoming';
    }

    public static function label(string $phase): string
    {
        return match ($phase) {
            'ended'   => 'انتهت',
            'ongoing' => 'جارية الآن',
            default   => 'قادمة',
        };
    }
}

