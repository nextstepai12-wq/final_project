<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterQualification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات مؤهلات المركز. */
class CenterQualificationFactory extends Factory
{
    protected $model = CenterQualification::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'type' => 'license',
            'title' => fake()->sentence(3),
            'file_path' => 'qualifications/example.pdf',
            'status' => 'pending',
        ];
    }
}
