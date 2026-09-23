<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * إشعار عند إنشاء تذكرة دعم جديدة.
     */
    public function ticketCreated(int $universityId, string $ticketTitle): Notification
    {
        return Notification::create([
            'university_id' => $universityId,
            'category'      => 'tickets',
            'title'         => 'تذكرة دعم جديدة',
            'description'   => 'تم إنشاء تذكرة دعم جديدة: ' . $ticketTitle,
            'is_read'       => false,
        ]);
    }

    /**
     * إشعار عند إرسال مسودة وتحويلها إلى تذكرة مفتوحة.
     */
    public function ticketSent(int $universityId, string $ticketTitle): Notification
    {
        return Notification::create([
            'university_id' => $universityId,
            'category'      => 'tickets',
            'title'         => 'تم إرسال تذكرة الدعم',
            'description'   => 'تم إرسال تذكرة الدعم: ' . $ticketTitle,
            'is_read'       => false,
        ]);
    }
}
