<?php

namespace App\Policies\Center;

use App\Models\User;

/** سياسة عزل دورات المركز حسب المركز المرتبط بالمستخدم. */
class CoursePolicy
{
    public function viewAny(User $user): bool { return $this->isCenterUser($user); }
    public function view(User $user, object $course): bool { return $this->owns($user, $course); }
    public function create(User $user): bool { return $this->canWrite($user); }
    public function update(User $user, object $course): bool { return $this->owns($user, $course); }
    public function delete(User $user, object $course): bool { return $this->owns($user, $course); }
    private function owns(User $user, object $model): bool { return $this->canWrite($user) && (int) $user->center_id === (int) $model->center_id; }
    private function isCenterUser(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager', 'center_viewer'], true) && $user->center_id !== null; }
    private function canWrite(User $user): bool { return in_array($user->role, ['center', 'center_admin', 'center_manager'], true) && $user->center_id !== null; }
}
