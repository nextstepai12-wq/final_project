<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'students_recommendations',
        'tickets',
        'programs',
        'team',
        'billing',
        'weekly_summary',
    ];

    protected $casts = [
        'students_recommendations' => 'boolean',
        'tickets' => 'boolean',
        'programs' => 'boolean',
        'team' => 'boolean',
        'billing' => 'boolean',
        'weekly_summary' => 'boolean',
    ];

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
