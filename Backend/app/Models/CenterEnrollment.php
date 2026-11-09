<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CenterEnrollment extends Model
{
    use HasFactory;
    protected $table = 'center_enrollments';
    protected $guarded = [];

    /** الدورة التي يتبع لها التسجيل. */
    public function course()
    {
        return $this->belongsTo(CenterCourse::class, 'center_course_id');
    }
}
