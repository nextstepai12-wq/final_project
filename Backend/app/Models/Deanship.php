<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deanship extends Model
{protected $fillable = [
    'university_id',
    'faculty_id',
    'name',
    'code',
    'cover_image',
    'description',
    'departments',
    'status',
    'dean_name',
    'email',
    'phone',
];

protected $casts = [
    'departments' => 'array', // JSON
];

    /**
     * العمادة تنتمي لجامعة واحدة
     */
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    /**
     * العمادة ممكن تنتمي لكلية واحدة (أو null إذا عمادة عامة)
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * العمادة "لديها" عدة تخصصات (علاقة إجبارية: كل major لازم يكون إله deanship_id)
     * $deanship->majors
     */
    public function majors(): HasMany
    {
        return $this->hasMany(Major::class);
    }

    /**
     * دالة مساعدة: هل هذي عمادة عامة (ما تتبع أي كلية)؟
     */
    public function isGeneral(): bool
    {
        return is_null($this->faculty_id);
    }

    /*
     * ملاحظة: شلنا دالة departments() اللي كانت مكررة مع majors()
     * وكانت بترجع نفس البيانات (Major) تحت اسم غلط.
     */
}
