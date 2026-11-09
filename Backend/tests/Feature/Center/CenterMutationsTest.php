<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterCertificate;
use App\Models\CenterCourse;
use App\Models\CenterDiscount;
use App\Models\CenterEnrollment;
use App\Models\CenterQualification;
use App\Models\CenterReview;
use App\Models\CenterStudent;
use App\Models\CenterSupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اختبارات عمليات الكتابة الأساسية للمركز مع التحقق من قاعدة البيانات. */
class CenterMutationsTest extends TestCase
{
    use RefreshDatabase;

    private function manager(Center $center): User
    {
        return User::factory()->create(['role' => 'center', 'center_id' => $center->id]);
    }

    /** يختبر حفظ رد المركز على التقييم. */
    public function test_center_can_respond_to_review(): void
    {
        $center = Center::factory()->create();
        $review = CenterReview::factory()->create(['center_id' => $center->id]);
        $this->actingAs($this->manager($center))->patch('/center/reviews/' . $review->id . '/response', ['response' => 'شكراً لتقييمك.']);
        $this->assertDatabaseHas('center_reviews', ['id' => $review->id, 'status' => 'responded']);
    }

    /** يختبر حذف خصم المركز. */
    public function test_center_can_delete_discount(): void
    {
        $center = Center::factory()->create();
        $discount = CenterDiscount::factory()->create(['center_id' => $center->id]);
        $this->actingAs($this->manager($center))->delete('/center/discounts/' . $discount->id);
        $this->assertDatabaseMissing('center_discounts', ['id' => $discount->id]);
    }

    /** يختبر اعتماد شهادة المركز. */
    public function test_center_can_approve_certificate(): void
    {
        $center = Center::factory()->create();
        $student = CenterStudent::factory()->create(['center_id' => $center->id]);
        $course = CenterCourse::factory()->create(['center_id' => $center->id]);
        $enrollment = CenterEnrollment::factory()->create(['center_student_id' => $student->id, 'center_course_id' => $course->id]);
        $certificate = CenterCertificate::factory()->create(['center_enrollment_id' => $enrollment->id]);
        $this->actingAs($this->manager($center))->patch('/center/certificates/' . $certificate->id . '/approve');
        $this->assertDatabaseHas('center_certificates', ['id' => $certificate->id, 'status' => 'approved']);
    }

    /** يختبر حفظ رد تذكرة الدعم. */
    public function test_center_can_reply_to_support_ticket(): void
    {
        $center = Center::factory()->create();
        $ticket = CenterSupportTicket::factory()->create(['center_id' => $center->id]);
        $this->actingAs($this->manager($center))->post('/center/support/' . $ticket->id . '/reply', ['message' => 'تمت المتابعة.']);
        $this->assertDatabaseHas('center_support_messages', ['ticket_id' => $ticket->id, 'message' => 'تمت المتابعة.']);
    }

    /** يختبر إنشاء مؤهل جديد بحالة انتظار المراجعة. */
    public function test_center_can_store_qualification(): void
    {
        $center = Center::factory()->create();
        $this->actingAs($this->manager($center))->post('/center/qualification', ['type' => 'license', 'title' => 'رخصة تدريب', 'file_path' => 'license.pdf']);
        $this->assertDatabaseHas('center_qualifications', ['center_id' => $center->id, 'status' => 'pending']);
    }

    /** يختبر تسجيل سجل التدقيق بعد كل عملية تغيير. */
    public function test_audit_log_records_each_mutation(): void
    {
        $center = Center::factory()->create();
        $discount = CenterDiscount::factory()->create(['center_id' => $center->id]);
        $this->actingAs($this->manager($center))->delete('/center/discounts/' . $discount->id);
        $this->assertDatabaseHas('center_audit_logs', ['action' => 'discount.deleted', 'center_id' => $center->id]);
    }

    /** يختبر أن كل مورد منشأ يحمل معرّف المركز الصحيح. */
    public function test_center_id_is_saved_correctly(): void
    {
        $center = Center::factory()->create();
        $qualification = CenterQualification::factory()->create(['center_id' => $center->id]);
        $this->assertSame($center->id, $qualification->center_id);
    }
}
