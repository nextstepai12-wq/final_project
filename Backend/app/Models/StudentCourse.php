<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج المادة المسجلة (StudentCourse Model)
 * يمثل المواد التي يختارها الطالب من الخطة الدراسية ليسجلها أو ليحتفظ بحالتها (كـ مجتازة أو مسجلة).
 */
class StudentCourse extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بالنموذج.
     * @var string
     */
    protected $table = 'student_courses';

    /**
     * الحقول القابلة للتعبئة.
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'study_plan_course_id',
        'status',
        'completed_at',
    ];

    /**
     * الحقول التي سيتم تحويل نوع بياناتها.
     * @var array<string, string>
     */
    protected $casts = [
        'completed_at' => 'datetime',
    ];

    /**
     * علاقة (ينتمي إلى): المادة المسجلة تنتمي لطالب معين.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة (ينتمي إلى): المادة المسجلة ترتبط بمادة معينة من الخطة الدراسية.
     *
     * @return BelongsTo
     */
    public function studyPlanCourse(): BelongsTo
    {
        return $this->belongsTo(StudyPlanCourse::class, 'study_plan_course_id');
    }
}
