<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\CenterReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات تقييمات الدورات والمراكز. */
class CenterReviewFactory extends Factory
{
    protected $model = CenterReview::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'center_course_id' => CenterCourse::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'status' => 'published',
        ];
    }
}
