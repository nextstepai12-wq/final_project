<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterCertificate;
use App\Models\CenterCourse;
use App\Models\CenterDiscount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اختبارات تطبيق سياسات الملكية والأدوار على عمليات المركز. */
class CenterPoliciesTest extends TestCase
{
    use RefreshDatabase;

    /** يتأكد أن مدير مركز لا يستطيع حذف دورة مركز آخر. */
    public function test_center_a_cannot_delete_center_b_course(): void
    {
        $centerA = Center::factory()->create();
        $centerB = Center::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $centerA->id]);
        $course = CenterCourse::factory()->create(['center_id' => $centerB->id]);

        $this->actingAs($user)
            ->delete('/center/courses/' . $course->id)
            ->assertForbidden();
    }

    /** يتأكد أن المدير فقط يستطيع اعتماد شهادة تابعة لمركزه. */
    public function test_only_center_manager_can_approve_certificate(): void
    {
        $center = Center::factory()->create();
        $course = CenterCourse::factory()->create(['center_id' => $center->id]);
        $certificate = CenterCertificate::factory()->create([
            'center_enrollment_id' => \App\Models\CenterEnrollment::factory()->create([
                'center_course_id' => $course->id,
                'center_student_id' => \App\Models\CenterStudent::factory()->create(['center_id' => $center->id])->id,
            ])->id,
        ]);
        $viewer = User::factory()->create(['role' => 'center_viewer', 'center_id' => $center->id]);
        $this->actingAs($viewer)
            ->patch('/center/certificates/' . $certificate->id . '/approve')
            ->assertForbidden();
    }

    /** يتأكد أن الحساب القارئ لا يستطيع حذف الخصومات. */
    public function test_viewer_cannot_write(): void
    {
        $center = Center::factory()->create();
        $discount = CenterDiscount::factory()->create(['center_id' => $center->id]);
        $viewer = User::factory()->create(['role' => 'center_viewer', 'center_id' => $center->id]);

        $this->actingAs($viewer)
            ->delete('/center/discounts/' . $discount->id)
            ->assertForbidden();
    }
}
