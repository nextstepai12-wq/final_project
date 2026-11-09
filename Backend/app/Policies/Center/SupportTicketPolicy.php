<?php

namespace App\Policies\Center;

use App\Models\User;

/** سياسة تذاكر الدعم التابعة لمركز المستخدم. */
class SupportTicketPolicy
{
    public function viewAny(User $user): bool { return $this->isCenterUser($user); }
    public function view(User $user, object $model): bool { return $this->owns($user, $model); }
    public function create(User $user): bool { return $this->canWrite($user); }
    public function update(User $user, object $model): bool { return $this->owns($user, $model); }
    public function delete(User $user, object $model): bool { return $this->owns($user, $model); }
    private function owns(User $user, object $model): bool { return $this->canWrite($user) && (int) $user->center_id === (int) $model->center_id; }
    private function isCenterUser(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true) && $user->center_id !== null; }
    private function canWrite(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager'], true) && $user->center_id !== null; }
}
