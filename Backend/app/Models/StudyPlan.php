<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyPlan extends Model
{
    protected $fillable = [
        'major_id',
        'university_id',
        'title',
        'academic_year',
        'version_label',
        'ucas_code',
        'total_credit_hours',
        'is_current',

        // مصدر الخطة
        'source_pdf_path',
        'source_pdf_original_name',
        'input_method',

        // AI processing
        'status',
        'processing_error',
        'raw_extracted_data',

        // Users
        'uploaded_by',
        'confirmed_by',
        'confirmed_at',
    ];

    protected $casts = [
        'academic_year' => 'integer',
        'total_credit_hours' => 'integer',
        'is_current' => 'boolean',
        'raw_extracted_data' => 'array',
        'confirmed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function studyPlanCourses(): HasMany
    {
        return $this->hasMany(StudyPlanCourse::class)
            ->orderBy('year_number')
            ->orderBy('semester_number')
            ->orderBy('order_index');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isEditable(): bool
    {
        return in_array($this->status, ['extracted', 'failed']);
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isAiImported(): bool
    {
        return $this->input_method === 'ai';
    }

    public function isManual(): bool
    {
        return $this->input_method === 'manual';
    }



    
}
