<?php

namespace App\Models;

use App\Models\AcademicInterest;
use App\Models\Center;
use App\Models\OrganizationMember;
use App\Models\RecommendationResult;
use App\Models\StudentProfile;
use App\Models\StudentSurveyResponse;
use App\Models\University;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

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
           'username',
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





//////
public function studentProfile()
{
    return $this->hasOne(StudentProfile::class);
}



public function topRecommendation()
{
    return $this->hasOne(RecommendationResult::class)->orderByDesc('match_percentage');
}


public function favorites(): HasMany
{
    return $this->hasMany(Favorite::class);
}



public function studentCourses(): HasMany
{
    return $this->hasMany(StudentCourse::class);
}

public function userNotifications()
{
    return $this->hasMany(UserNotification::class);
}
}
