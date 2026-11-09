<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterStudent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات المتدربين المرتبطين بالمركز. */
class CenterStudentFactory extends Factory
{
    protected $model = CenterStudent::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'student_number' => fake()->unique()->numerify('STU#####'),
            'source' => 'manual',
            'status' => 'active',
        ];
    }
}
