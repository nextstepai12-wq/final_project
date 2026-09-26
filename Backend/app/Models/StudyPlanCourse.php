<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyPlanCourse extends Model
{
    protected $table = 'study_plan_courses';

    protected $fillable = [
        'study_plan_id',
        'course_id',

        // بيانات المقرر المباشرة — للفلو الجديد
        'code',
        'name_ar',
        'name_en',
        'credit_hours',
        'course_type',
        'theory_hours',
        'practical_hours',

        // بيانات الخطة
        'year_number',
        'semester_number',
        'is_elective',

        // البيانات القديمة — للحفاظ على التوافق
        'credit_hours_override',
        'theory_hours_override',
        'practical_hours_override',

        'order_index',
    ];

    protected $casts = [
        'year_number' => 'integer',
        'semester_number' => 'integer',
        'is_elective' => 'boolean',

        // البيانات الجديدة
        'credit_hours' => 'integer',
        'theory_hours' => 'integer',
        'practical_hours' => 'integer',

        // البيانات القديمة
        'credit_hours_override' => 'integer',
        'theory_hours_override' => 'integer',
        'practical_hours_override' => 'integer',

        'order_index' => 'integer',
    ];

    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function prerequisites(): HasMany
    {
        return $this->hasMany(StudyPlanCoursePrerequisite::class);
    }

    /**
     * الساعات الفعلية للمقرر.
     *
     * الفلو الجديد:
     * يستخدم credit_hours المخزنة مباشرة في study_plan_courses.
     *
     * الفلو القديم:
     * يستخدم credit_hours_override إن وُجد،
     * وإلا يرجع إلى default_total_hours من جدول courses.
     */
    public function getEffectiveCreditHoursAttribute(): int
    {
        // المقرر الجديد المخزن مباشرة داخل الخطة
        if ($this->credit_hours !== null) {
            return (int) $this->credit_hours;
        }

        // المقرر القديم مع override
        if ($this->credit_hours_override !== null) {
            return (int) $this->credit_hours_override;
        }

        // المقرر القديم المرتبط بجدول courses
        return (int) ($this->course?->default_total_hours ?? 0);
    }

    /**
     * رمز المقرر الذي يتم عرضه.
     *
     * الجديد: من study_plan_courses
     * القديم: من courses
     */
    public function getEffectiveCodeAttribute(): ?string
    {
        return $this->code ?? $this->course?->code;
    }

    /**
     * الاسم العربي الذي يتم عرضه.
     */
    public function getEffectiveNameArAttribute(): ?string
    {
        return $this->name_ar ?? $this->course?->name_ar;
    }

    /**
     * الاسم الإنجليزي الذي يتم عرضه.
     */
    public function getEffectiveNameEnAttribute(): ?string
    {
        return $this->name_en ?? $this->course?->name_en;
    }
}
