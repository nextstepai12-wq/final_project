<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * اختبارات لوحة الدورة وعزلها بين المراكز.
 */
class CourseDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * التحقق من رفض الوصول إلى لوحة دورة تخص مركزاً آخر عبر API.
     */
    public function test_course_dashboard_rejects_course_from_another_center(): void
    {
        $ownCenter = Center::factory()->create();
        $otherCourse = CenterCourse::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $ownCenter->id]);

        $this->actingAs($user)->getJson("/api/center/courses/{$otherCourse->id}/dashboard")
            ->assertNotFound();
    }

    /**
     * التحقق من إرجاع بيانات JSON لمالك الدورة.
     */
    public function test_course_dashboard_returns_json_for_owner(): void
    {
        $center = Center::factory()->create();
        $course = CenterCourse::factory()->create(['center_id' => $center->id]);
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)->getJson("/api/center/courses/{$course->id}/dashboard")
            ->assertOk()
            ->assertJsonPath('course.id', $course->id)
            ->assertJsonStructure(['course', 'stats']);
    }

    /**
     * التحقق من حذف صفحة الويب للوحة الدورة وإرجاع 404 عند محاولة طلبها.
     */
    public function test_course_dashboard_web_route_is_removed(): void
    {
        $center = Center::factory()->create();
        $course = CenterCourse::factory()->create(['center_id' => $center->id]);
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);

        $this->actingAs($user)
            ->get("/center/courses/{$course->id}/dashboard")
            ->assertNotFound();
    }
}

/*
ملاحظات الصيانة:
- اختبارات عزل إحصاءات الدورة والتأكد من عدم وصول المراكز لبيانات دورات مراكز أخرى.
- تم التحقق من واجهة الـ JSON API، والتأكد من إزالة مسار صفحة الويب غير المرغوب به.
*/
