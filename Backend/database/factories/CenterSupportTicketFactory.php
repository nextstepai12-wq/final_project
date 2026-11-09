<?php

namespace Database\Factories;

use App\Models\Center;
use App\Models\CenterSupportTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

/** مصنع بيانات تذاكر دعم المركز. */
class CenterSupportTicketFactory extends Factory
{
    protected $model = CenterSupportTicket::class;

    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'ticket_number' => 'TKT-' . fake()->unique()->numerify('######'),
            'subject' => fake()->sentence(4),
            'category' => 'technical',
            'priority' => 'normal',
            'status' => 'open',
        ];
    }
}
