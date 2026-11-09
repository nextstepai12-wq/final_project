<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentJobMatch extends Model
{
    protected $table = 'student_job_matches';
    public $timestamps = false;
    protected $guarded = ['*'];

    protected $casts = [
        'match_score'    => 'float',
        'matched_skills' => 'array',
        'missing_skills' => 'array',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(CareerJob::class, 'job_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
