<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج المنحة الدراسية[cite: 2]
 */
class Scholarship extends Model
{
    protected $fillable = [
        'university_id',
        'deanship_faculty_id',
        'major_id',
        'title',
        'provider',
        'description',
        'benefits',
        'eligibility',
        'documents',
        'steps',
        'min_score',
        'max_score',
        'discount_percentage',
        'type',
        'cover_image',
<<<<<<< HEAD
        'deadline',
        'apply_url',
        'country',
        'location',
        'is_external',
=======
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        'is_active',
    ];

    protected $casts = [
        'min_score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
<<<<<<< HEAD
        'is_external' => 'boolean',
        'benefits' => 'array',
        'eligibility' => 'array',
        'documents' => 'array',
        'steps' => 'array',
=======
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

 // Major.php — بعد التصحيح
public function faculty(): BelongsTo
{
    return $this->belongsTo(Faculty::class);
}

public function deanship(): BelongsTo
{
    return $this->belongsTo(Deanship::class);
}

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }
}