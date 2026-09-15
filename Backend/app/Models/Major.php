<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * نموذج التخصص الأكاديمي[cite: 2]
 */
class Major extends Model
{
    protected $fillable = [
        'deanship_faculty_id', // keeping as requested for old code
        'faculty_id',
        'deanship_id',
        'title',
        'degree_type',
        'cover_image',
        'video_url',
        'study_plan_image',
        'study_plan_file_url',
        'min_high_school_score',
        'credit_hour_fee',
        'total_credit_hours',
        'description',
        'career_opportunities',
    ];

    protected $casts = [
        'min_high_school_score' => 'decimal:2',
        'credit_hour_fee' => 'decimal:2',
        'total_credit_hours' => 'integer',
    ];

    // علاقة التبعية للكلية
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    // علاقة التبعية للعمادة
    public function deanship(): BelongsTo
    {
        return $this->belongsTo(Deanship::class, 'deanship_id');
    }

    // علاقة التبعية للكلية / العمادة (القديمة، تم الإبقاء عليها كما طلبت)
    public function deanshipFaculty(): BelongsTo
    {
        return $this->belongsTo(DeanshipFaculty::class, 'deanship_faculty_id');
    }

    // علاقة (واحد لمتعدد) مع المنح المتاحة لهذا التخصص[cite: 2]
    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }

    // علاقة (واحد لمتعدد) مع نتائج التوصيات التابعة للتخصص[cite: 2]
    // علاقة (واحد لمتعدد) مع نتائج التوصيات التابعة للتخصص[cite: 2]
    public function recommendationResults(): HasMany
    {
        return $this->hasMany(RecommendationResult::class);
    }

    // علاقة مع الخطط الدراسية
    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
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

    /**
     * علاقة التبعية لجدول البصمة السيكومترية الخاص بالاستبيان
     */
    public function psychometricProfile(): HasOne
    {
        return $this->hasOne(MajorPsychometricProfile::class);
    }
}
