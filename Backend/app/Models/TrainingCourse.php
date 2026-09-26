<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingCourse extends Model
{
    protected $fillable = [
        'title', 'provider', 'icon', 'duration', 'level', 
        'price', 'price_label', 'match_percentage', 
        'description', 'why', 'link'
    ];
}
