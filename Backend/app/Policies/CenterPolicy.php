<?php

namespace App\Policies;

use App\Models\Center;
use App\Models\User;

/** سياسة تعديل بيانات المركز بحسب دور المستخدم وارتباطه بالمركز. */
class CenterPolicy
{
    /** يسمح بالاطلاع لحسابات المركز، بما فيها الحساب القارئ فقط. */
    public function view(User $user, Center $center): bool
    {
        return $this->belongsToCenter($user, $center);
    }

    /** يسمح بالتعديل للمديرين فقط، وليس لحساب القارئ. */
    public function update(User $user, Center $center): bool
    {
        return $this->belongsToCenter($user, $center)
            && in_array($user->role, ['center', 'center_admin', 'center_manager'], true);
    }

    private function belongsToCenter(User $user, Center $center): bool
    {
        return in_array($user->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true)
            && (int) $user->center_id === (int) $center->id;
    }
}
