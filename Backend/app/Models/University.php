<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    protected $fillable = [
        'name',
        'cover_image',
        'logo',
        'location',
        'description',
        'vision_mission',
        'website_url',
        'phone',
        'email',
        'type',
    ];

    /**
     * الجامعة لديها عدة منح
     */
    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }

    /**
     * الجامعة لديها عدة كليات
     */
    public function faculties(): HasMany
    {
        return $this->hasMany(Faculty::class);
    }

    /**
     * الجامعة لديها عدة عمادات
     */
    public function deanships(): HasMany
    {
        return $this->hasMany(Deanship::class);
    }

    /**
     * هل الكيان كلية مستقلة؟
     */
    public function isCollege(): bool
    {
        return $this->type === 'college';
    }

    /**
     * الجامعة لديها عدة مقررات
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * الجامعة لديها عدة خطط دراسية
     */
    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
    }
}
