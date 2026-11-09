<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اختبارات عزل حسابات المراكز عن بعضها وعن الأدوار الأخرى. */
class CenterIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_center_user_can_access_only_center_routes_for_a_linked_center(): void
    {
        $center = Center::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)->get('/center/settings')->assertOk();
    }

    public function test_unlinked_center_user_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'center', 'center_id' => null]);

        $this->actingAs($user)->get('/center/settings')->assertForbidden();
    }

    public function test_non_center_user_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'student', 'center_id' => null]);

        $this->actingAs($user)->get('/center/settings')->assertForbidden();
    }
}
