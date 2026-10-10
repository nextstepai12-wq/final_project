<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentArticle extends Model
{
    protected $table = 'student_articles';

    protected $fillable = [
        'slug', 'title', 'summary', 'image_url',
        'category', 'read_minutes', 'url',
    ];
}
