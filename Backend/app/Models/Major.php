<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\StudyPlan;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Major extends Model
{
  protected $fillable = [
    'faculty_id',
    'deanship_id',
    'title',
    'cover_image',
    'video_url',
    'study_plan_image',
    'study_plan_file_url',
    'min_high_school_score',
    'credit_hour_fee',
    'total_credit_hours',
    'description',
    'career_opportunities',

    // 🆕 الناقصين
    'degree',
    'duration_years',
    'track_ids',
    'admission_rate',
    'goals',
    'qualifications',
    'skills',
    'target_skills',
    'journey',
    'career_paths',
    'status',
];
protected $casts = [
    'min_high_school_score' => 'decimal:2',
    'credit_hour_fee'       => 'decimal:2',
    'total_credit_hours'    => 'integer',

    // 🆕 الناقصين
    'track_ids'       => 'array',   // jsonb
    'skills'          => 'array',   // jsonb
    'target_skills'   => 'array',   // jsonb
    'journey'         => 'array',   // jsonb
    'career_paths'    => 'array',   // jsonb
 'career_opportunities'  => 'array',
    ];

    public function deanship(): BelongsTo
    {
        return $this->belongsTo(Deanship::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }

    public function recommendationResults(): HasMany
    {
        return $this->hasMany(RecommendationResult::class);
    }

    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
    }

    public function currentStudyPlan(): HasOne
    {
        return $this->hasOne(StudyPlan::class)
            ->where('is_current', true);
    }
    // أو لو بدك آخر خطة اتحطت بغض النظر عن is_current (لعرضها حتى لو لسا مش مؤكدة)
public function latestStudyPlan(): HasOne
{
    return $this->hasOne(StudyPlan::class)->latestOfMany();
}





public function highSchoolBranches(): BelongsToMany
{
    return $this->belongsToMany(
        HighSchoolBranch::class,
        'major_high_school_branch',
        'major_id',
        'high_school_branch_id'
    );
}



public function psychometricProfile(): HasOne
{
    return $this->hasOne(MajorPsychometricProfile::class, 'major_id');
}

}
