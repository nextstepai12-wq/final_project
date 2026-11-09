<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterPayment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات المدفوعات الخاصة بالمركز. */
class CenterPaymentFactory extends Factory
{
    protected $model = CenterPayment::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'amount' => 500,
            'currency' => 'SAR',
            'status' => 'paid',
            'paid_at' => now(),
        ];
    }
}
