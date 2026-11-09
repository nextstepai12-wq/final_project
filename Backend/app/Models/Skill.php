<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'skills';   // اختياري، الاسم الافتراضي نفسه

    protected $fillable = ['name', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'student_skills');
    }

    public function jobs()
    {
        return $this->belongsToMany(CareerJob::class, 'job_skills', 'skill_id', 'job_id');
    }
}
