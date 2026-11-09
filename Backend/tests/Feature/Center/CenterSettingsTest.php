<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اختبارات حفظ إعدادات المركز والتحقق من الحقول المسموحة. */
class CenterSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_settings_are_saved(): void
    {
        $center = Center::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)->patch('/center/settings', [
            'name' => 'مركز محدث',
            'phone' => '+966511111111',
            'website' => 'https://updated.example.test',
            'city' => 'جدة',
            'address' => 'شارع التدريب',
        ])->assertRedirect('/center/settings');

        $this->assertDatabaseHas('centers', [
            'id' => $center->id,
            'name' => 'مركز محدث',
            'phone' => '+966511111111',
            'city' => 'جدة',
        ]);
    }

    public function test_invalid_website_is_rejected(): void
    {
        $center = Center::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)->patch('/center/settings', [
            'name' => 'مركز',
            'website' => 'not-a-url',
        ])->assertSessionHasErrors('website');
    }
}
