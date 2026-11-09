<?php

namespace Database\Factories;

use App\Models\CenterCourse;
use App\Models\CenterEnrollment;
use App\Models\CenterStudent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات تسجيلات المتدربين في الدورات. */
class CenterEnrollmentFactory extends Factory
{
    protected $model = CenterEnrollment::class;

    public function definition(): array
    {
        return [
            'center_student_id' => CenterStudent::factory(),
            'center_course_id' => CenterCourse::factory(),
            'status' => 'enrolled',
            'enrolled_at' => now(),
            'final_grade' => null,
        ];
    }
}
