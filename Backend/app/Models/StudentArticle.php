<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentArticle extends Model
{
    protected $table = 'student_articles';

   protected $fillable = [
    'slug', 'title', 'summary', 'content', 'image_url',
    'category', 'read_minutes', 'url',
    'user_id', 'status', 'rejection_reason', 'reviewed_by', 'reviewed_at',
    'source', 'author_name', 'author_role', 'read_time', 'cover_url',
];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }


}
