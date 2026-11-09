<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** نموذج رسالة دعم محفوظة ضمن تذكرة مركز. */
class CenterSupportMessage extends Model
{
    use HasFactory;

    protected $table = 'center_support_messages';
    protected $guarded = [];

    protected $casts = [
        'is_internal' => 'boolean',
        'attachments' => 'array',
    ];

    /** التذكرة التي تحتوي الرسالة. */
    public function ticket()
    {
        return $this->belongsTo(CenterSupportTicket::class, 'ticket_id');
    }

    /** المستخدم الذي كتب الرسالة. */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** المركز صاحب التذكرة. */
    public function center()
    {
        return $this->belongsTo(Center::class);
    }
}
