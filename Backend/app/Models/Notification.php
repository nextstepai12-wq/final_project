<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'category',
        'title',
        'description',
        'is_read',
        'meta',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'meta' => 'array',
    ];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    // scopes بتساعد بالفلترة يلي طالبها الفرونت (تصنيف + يوم)

    public function scopeForUniversity($query, int $universityId)
    {
        return $query->where('university_id', $universityId);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeCategory($query, ?string $category)
    {
        if (!$category || $category === 'all') {
            return $query;
        }

        return $query->where('category', $category);
    }

    public function scopeDay($query, ?string $day)
    {
        return match ($day) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'yesterday' => $query->whereDate('created_at', now()->subDay()->toDateString()),
            'lastweek' => $query->whereBetween('created_at', [
                now()->subDays(7)->startOfDay(),
                now()->subDays(2)->endOfDay(),
            ]),
            default => $query,
        };
    }
}
