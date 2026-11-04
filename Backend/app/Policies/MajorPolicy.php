<?php

namespace App\Policies;

use App\Models\Major;
use App\Models\User;

/**
 * سياسة صلاحيات التخصصات (Major)
 * التخصص مربوط دائماً بعمادة، وبكلية اختيارياً.
 * كل الروابط الموجودة لازم تتبع جامعة المستخدم.
 */
class MajorPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, Major $major): bool
    {
        return $this->belongsToUser($user, $major);
    }

    public function update(User $user, Major $major): bool
    {
        return $this->belongsToUser($user, $major);
    }

    public function delete(User $user, Major $major): bool
    {
        return $this->belongsToUser($user, $major);
    }

    private function belongsToUser(User $user, Major $major): bool
    {
        if ($user->role !== 'university' || $user->university_id === null) {
            return false;
        }

        $universityId = (int) $user->university_id;

        $deanshipUniversity = $major->deanship?->university_id;

        if ($deanshipUniversity === null || (int) $deanshipUniversity !== $universityId) {
            return false;
        }

        if ($major->faculty_id) {
            $facultyUniversity = $major->faculty?->university_id;

            if ($facultyUniversity === null || (int) $facultyUniversity !== $universityId) {
                return false;
            }
        }

        return true;
    }
}
