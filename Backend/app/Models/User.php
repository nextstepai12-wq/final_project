<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
        'university_id',
        'center_id',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'must_change_password' => 'boolean',
    ];
    public function profile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function academicInterests(): BelongsToMany
    {
        return $this->belongsToMany(AcademicInterest::class, 'student_academic_interests', 'user_id', 'interest_id');
    }

    public function surveyResponses(): HasMany
    {
        return $this->hasMany(StudentSurveyResponse::class);
    }

    public function recommendationResults(): HasMany
    {
        return $this->hasMany(RecommendationResult::class);
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function center(): BelongsTo
    {
        return $this->belongsTo(Center::class);
    }

<<<<<<< HEAD
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skills');
    }
}
=======

public function organizationMemberships(): HasMany
{
    return $this->hasMany(OrganizationMember::class);
}

public function hasPermission(string $permission): bool
{
    if ($this->role !== 'university' || is_null($this->university_id)) {
        return false;
    }

    $membership = $this->organizationMemberships()
        ->where('organization_type', 'university')
        ->where('organization_id', $this->university_id)
        ->where('status', 'active')
        ->first();

    if (! $membership) {
        return false;
    }

    return match ($membership->role) {
        'admin'  => true,
        'editor' => in_array($permission, [
            'manage-academic-content', // بس هاي مسموحة للـ editor
        ], true),
        default  => false,
    };
}

}
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
