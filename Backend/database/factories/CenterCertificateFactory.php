<?php

namespace Database\Factories;

use App\Models\CenterCertificate;
use App\Models\CenterEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات الشهادات الناتجة عن التسجيلات. */
class CenterCertificateFactory extends Factory
{
    protected $model = CenterCertificate::class;

    public function definition(): array
    {
        return [
            'center_enrollment_id' => CenterEnrollment::factory(),
            'certificate_number' => 'CERT-' . fake()->unique()->numerify('######'),
            'status' => 'pending',
        ];
    }
}
