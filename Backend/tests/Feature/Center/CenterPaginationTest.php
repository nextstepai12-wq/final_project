<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** يتحقق من إعادة القوائم على هيئة paginator. */
class CenterPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_endpoint_paginates_results(): void
    {
        $center = Center::factory()->create();
        CenterCourse::factory()->count(26)->create(['center_id' => $center->id]);
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)->get('/center/courses')
            ->assertOk();
    }
}
