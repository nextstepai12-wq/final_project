<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    protected $table = 'jobs';          // جدول المهندس، ليس طابور Laravel
    public $timestamps = false;         // المهندس يديرها

    protected $casts = [
        'expires_at'       => 'datetime',
        'source_posted_at' => 'datetime',
        'salary_min'       => 'float',
        'salary_max'       => 'float',
    ];

    // لا نملأ هذا الجدول من Laravel أبداً
    protected $guarded = ['*'];

    // raw_data غير مطلوب في العرض، وقد يكون ضخماً
    protected $hidden = ['raw_data', 'duplicate_hash', 'processing_error'];

    public function source(): BelongsTo
    {
        return $this->belongsTo(JobSource::class, 'source_id');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(StudentJobMatch::class, 'job_id');
    }
}
