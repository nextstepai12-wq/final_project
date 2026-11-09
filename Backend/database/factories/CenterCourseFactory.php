<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات الدورات التابعة للمركز. */
class CenterCourseFactory extends Factory
{
    protected $model = CenterCourse::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'title' => 'دورة ' . fake()->sentence(2),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'category' => 'تقنية',
            'level' => 'beginner',
            'delivery_mode' => 'in_person',
            'duration' => 12,
            'duration_unit' => 'hour',
            'capacity' => 25,
            'price' => 500,
            'currency' => 'SAR',
            'status' => 'published',
        ];
    }
}
