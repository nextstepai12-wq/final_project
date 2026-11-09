<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CenterStudent extends Model
{
    use HasFactory;
    protected $table = 'center_students';
    protected $guarded = [];

    protected $casts = [
        'progress_percentage' => 'integer',
        'final_score' => 'float',
    ];
}
