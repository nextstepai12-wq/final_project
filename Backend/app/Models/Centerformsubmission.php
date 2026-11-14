<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CenterFormSubmission extends Model
{
    protected $fillable = ['center_id', 'center_course_id', 'user_id', 'center_enrollment_id', 'answers'];

    protected $casts = ['answers' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
