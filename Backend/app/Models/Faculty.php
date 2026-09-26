<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Faculty extends Model
{
    protected $fillable = [
        'university_id',
        'name',
        'code',
        'cover_image',
        'description',
        'dean_name',
        'email',
    ];

    /**
     * علاقة: الكلية "تنتمي إلى" جامعة واحدة
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * علاقة: الكلية "لديها" عدة عمادات
     * $faculty->deanships
     */
    public function deanships(): HasMany
    {
        return $this->hasMany(Deanship::class);
    }

    /**
     * علاقة: كل التخصصات التابعة لكل عمادات هذي الكلية (علاقة غير مباشرة عبر deanships)
     * بما إنه Major ما إلها faculty_id مباشر (بس عبر deanship_id)،
     * لازم نستخدم hasManyThrough بدل hasMany العادية.
     * الاستخدام: $faculty->majors → يرجع كل تخصصات كل عمادات الكلية سوا
     */
    public function majors(): HasManyThrough
    {
        return $this->hasManyThrough(
            Major::class,
            Deanship::class,
            'faculty_id', // الفورين كي على جدول deanships اللي بيربط بـ faculties
            'deanship_id', // الفورين كي على جدول majors اللي بيربط بـ deanships
            'id',          // المفتاح المحلي بجدول faculties
            'id'           // المفتاح المحلي بجدول deanships
        );
    }


}
