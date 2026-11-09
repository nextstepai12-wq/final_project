<?php

namespace Database\Factories;

use App\Models\Center;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * مصنع بيانات المراكز.
 * ينشئ مركزاً واقعياً للاختبارات المعزولة.
 */
class CenterFactory extends Factory
{
    protected $model = Center::class;

    public function definition(): array
    {
        return [
            'name' => 'مركز ' . fake()->unique()->city(),
            'city' => 'الرياض',
            'address' => 'حي التدريب، شارع المعرفة',
            'phone' => '+966500000000',
            'website' => 'https://example.test',
            'description' => 'مركز تدريب للاختبارات.',
            'license_number' => 'TEST-' . fake()->unique()->numerify('######'),
            'status' => 'active',
        ];
    }
}
