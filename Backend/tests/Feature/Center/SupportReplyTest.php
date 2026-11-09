<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterSupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** اختبارات حفظ ردود الدعم وسجل التدقيق المرتبط بها. */
class SupportReplyTest extends TestCase
{
    use RefreshDatabase;

    /** يتأكد أن الرد يحفظ الرسالة وسجل التدقيق مع العلم الداخلي. */
    public function test_support_reply_is_persisted_and_audited(): void
    {
        $center = Center::factory()->create();
        $user = User::factory()->create(['role' => 'center', 'center_id' => $center->id]);
        $ticket = CenterSupportTicket::factory()->create(['center_id' => $center->id]);

        $this->actingAs($user)
            ->post('/center/support/' . $ticket->id . '/reply', [
                'message' => 'رد داخلي للاختبار',
                'is_internal' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('center_support_messages', [
            'ticket_id' => $ticket->id,
            'center_id' => $center->id,
            'message' => 'رد داخلي للاختبار',
            'is_internal' => true,
        ]);
        $this->assertDatabaseHas('center_audit_logs', [
            'center_id' => $center->id,
            'action' => 'support.replied',
        ]);
    }
}
