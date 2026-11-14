<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CenterCourseForm extends Model
{
    protected $fillable = ['center_course_id', 'title', 'intro', 'fields', 'is_active'];

    protected $casts = [
        'fields'    => 'array',
        'is_active' => 'boolean',
    ];
}
