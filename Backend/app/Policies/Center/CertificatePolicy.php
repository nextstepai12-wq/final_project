<?php

namespace App\Policies\Center;

use App\Models\User;

/** سياسة اعتماد الشهادات التابعة لمركز المستخدم. */
class CertificatePolicy
{
    public function viewAny(User $user): bool { return $this->isCenterUser($user); }
    public function view(User $user, object $model): bool { return $this->owns($user, $model); }
    public function create(User $user): bool { return $this->canWrite($user); }
    public function update(User $user, object $model): bool { return $this->canApprove($user, $model); }
    public function delete(User $user, object $model): bool { return $this->owns($user, $model); }
    private function owns(User $user, object $model): bool
    {
        $centerId = $model->center_id ?? $model->enrollment?->course?->center_id;

        return $this->canWrite($user) && (int) $user->center_id === (int) $centerId;
    }
    private function canApprove(User $user, object $model): bool { return $this->owns($user, $model) && in_array($user->role, ['center', 'center_admin', 'center_manager'], true); }
    private function isCenterUser(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true) && $user->center_id !== null; }
    private function canWrite(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager'], true) && $user->center_id !== null; }
}
