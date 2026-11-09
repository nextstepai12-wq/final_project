<?php

namespace App\Services;

use App\Models\User;

/**
 * خدمة إدارة والتحقق من صلاحيات مراكز التدريب.
 */
class CenterPermissionService
{
    /**
     * فحص ما إذا كان المستخدم يمتلك صلاحية محددة في مركزه.
     *
     * @param  User  $user
     * @param  string  $permission
     * @return bool
     */
    public function can(User $user, string $permission): bool
    {
        return $user->hasCenterPermission($permission);
    }

    /**
     * التحقق الإجباري من الصلاحية أو إلقاء استثناء 403.
     *
     * @param  User  $user
     * @param  string  $permission
     * @return void
     */
    public function require(User $user, string $permission): void
    {
        if (!$this->can($user, $permission)) {
            abort(403, 'لا تملك صلاحية: ' . $permission);
        }
    }
}

/*
ملاحظات الصيانة:
- خدمة برمجية مساعدة للتحقق البرمجي من صلاحيات موظفي المركز التدريبي.
- تتيح إمكانية الـ Dependency Injection في الـ Controllers أو الخدمات الأخرى.
*/
