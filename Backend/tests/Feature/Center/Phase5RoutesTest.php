<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5RoutesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * يختبر وجود جميع الـ routes الجديدة داخل مركز التطبيق.
     */
    public function test_all_new_routes_exist(): void
    {
        $this->withoutExceptionHandling();

        $routes = $this->app['router']->getRoutes()->getRoutesByName();

        foreach ([
            'center.courses.store',
            'center.courses.edit',
            'center.courses.update',
            'center.courses.publish',
            'center.courses.restore',
            'center.students.store',
            'center.students.update',
            'center.students.destroy',
            'center.discounts.store',
            'center.support.store',
            'center.settings.2fa.enable',
            'center.settings.api-keys.store',
        ] as $routeName) {
            $this->assertArrayHasKey($routeName, $routes, 'الـ route المطلوب غير موجود: ' . $routeName);
        }
    }

    /**
     * يختبر أن إنشاء دورة جديدة داخل المركز يعمل فعلياً ويُحفظ في قاعدة البيانات.
     */
    public function test_courses_store_works(): void
    {
        $center = Center::factory()->create();
        $user = User::factory()->create([
            'role' => 'center',
            'center_id' => $center->id,
        ]);

        $this->actingAs($user)
            ->post('/center/courses', [
                'title' => 'دورة اختبار Phase 5',
                'category' => 'تطوير',
                'level' => 'beginner',
                'duration' => 12,
                'price' => 299.99,
                'description' => 'وصف تجريبي لاختبار إنشاء الدورة.',
            ])
            ->assertSessionHas('status', 'تم إنشاء الدورة.');

        $this->assertDatabaseHas('center_courses', [
            'center_id' => $center->id,
            'title' => 'دورة اختبار Phase 5',
            'status' => 'draft',
        ]);
    }
}
