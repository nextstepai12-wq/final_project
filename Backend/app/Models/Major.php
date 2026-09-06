<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * نموذج التخصص الأكاديمي
 */
class Major extends Model
{
    protected $fillable = [
        'deanship_id', // إجباري: كل تخصص يتبع عمادة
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
    ];

    protected $casts = [
        'min_high_school_score' => 'decimal:2',
        'credit_hour_fee' => 'decimal:2',
        'total_credit_hours' => 'integer',
    ];

    // علاقة التبعية للعمادة (إجبارية لكل تخصص)
    public function deanship(): BelongsTo
    {
        return $this->belongsTo(Deanship::class);
    }

    /**
     * الوصول للكلية بشكل غير مباشر عن طريق العمادة.
     * الاستخدام: $major->faculty  → يرجع الكلية إذا العمادة تابعة لكلية، وإلا null
     * (Accessor وليست علاقة DB مباشرة، عشان نتجنب تكرار/تعارض البيانات)
     */
    public function faculty()
    {
        return $this->deanship?->faculty;
    }

    // علاقة (واحد لمتعدد) مع المنح المتاحة لهذا التخصص
    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }

    // علاقة (واحد لمتعدد) مع نتائج التوصيات التابعة للتخصص
    public function recommendationResults(): HasMany
    {
        return $this->hasMany(RecommendationResult::class);
    }
}
