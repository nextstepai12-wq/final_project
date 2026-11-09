<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterDiscount;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات خصومات المركز. */
class CenterDiscountFactory extends Factory
{
    protected $model = CenterDiscount::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'code' => fake()->unique()->bothify('DISC-####'),
            'type' => 'percentage',
            'amount' => 10,
            'usage_count' => 0,
            'is_active' => true,
        ];
    }
}
