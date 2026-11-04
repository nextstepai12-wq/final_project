<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QuizAttemptPolicy
{
    public function status(User $user): array
    {
        $base = DB::table('quiz_attempts')
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at');

        $count = (clone $base)->count();

        if ($count === 0) {
            return ['allowed' => true, 'attempts' => 0, 'available_at' => null, 'remaining_seconds' => 0];
        }

        $last  = Carbon::parse((clone $base)->max('completed_at'));
        $hours = config('quiz.cooldown_hours')[$count] ?? config('quiz.default_cooldown_hours');

        $availableAt = $last->copy()->addHours($hours);
        $allowed     = now()->gte($availableAt);

        return [
            'allowed'           => $allowed,
            'attempts'          => $count,
            'available_at'      => $availableAt,
            'remaining_seconds' => $allowed ? 0 : (int) now()->diffInSeconds($availableAt),
        ];
    }
}
