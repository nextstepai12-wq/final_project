<?php

namespace App\Models;

use App\Enums\CenterRole;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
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

    public function studentProfile(): HasOne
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

    public function topRecommendation(): HasOne
    {
        return $this->hasOne(RecommendationResult::class)->orderByDesc('match_percentage');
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

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function studentCourses(): HasMany
    {
        return $this->hasMany(StudentCourse::class);
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

private array $universityMembershipCache = [];

public function hasPermission(string $permission): bool
{
    if ($this->role !== 'university' || is_null($this->university_id)) {
        return false;
    }

    if (! array_key_exists($this->university_id, $this->universityMembershipCache)) {
        $this->universityMembershipCache[$this->university_id] = $this->organizationMemberships()
            ->where('organization_type', 'university')
            ->where('organization_id', $this->university_id)
            ->where('status', 'active')
            ->first();
    }

    $membership = $this->universityMembershipCache[$this->university_id];

    if (! $membership) {
        return false;
    }

    return match ($membership->role) {
        'admin'  => true,
        'editor' => in_array($permission, ['manage-academic-content'], true),
        default  => false,
    };
}
public function hasCenterPermission(string $permission): bool
{
    if (! $this->center_id) {
        return false;
    }

    $membership = $this->centerMembership($this->center_id);

    if ($membership) {
        $roleValue = $membership->center_role ?? 'viewer';
        $role = CenterRole::tryFrom($roleValue);

        if ($role) {
            return in_array($permission, $role->permissions(), true);
        }
    }

    if (in_array($this->role, ['center', 'center_admin'], true)) {
        return in_array($permission, CenterRole::OWNER->permissions(), true);
    }

    if ($this->role === 'center_viewer') {
        return in_array($permission, CenterRole::VIEWER->permissions(), true);
    }

    return false;
}
public function centerRole(): ?CenterRole
{
    if (! $this->center_id) {
        return null;
    }

    $membership = $this->centerMembership($this->center_id);

    if ($membership) {
        $roleValue = $membership->center_role ?? null;

        return $roleValue ? CenterRole::tryFrom($roleValue) : null;
    }

    if (in_array($this->role, ['center', 'center_admin'], true)) {
        return CenterRole::OWNER;
    }

    if ($this->role === 'center_viewer') {
        return CenterRole::VIEWER;
    }

    return null;
}



private array $membershipCache = [];

public function centerMembership(int $centerId): ?OrganizationMember
{
    if (! array_key_exists($centerId, $this->membershipCache)) {
        $this->membershipCache[$centerId] = OrganizationMember::query()
            ->where('user_id', $this->id)
            ->where('organization_type', 'center')
            ->where('organization_id', $centerId)
            ->where('status', 'active')
            ->first();
    }

    return $this->membershipCache[$centerId];
}
}
