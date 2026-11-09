<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/** نموذج تذكرة دعم مرتبطة بمركز. */
class CenterSupportTicket extends Model
{
    use HasFactory;

    protected $table = 'center_support_tickets';
    protected $guarded = [];

    /** الرسائل المتتابعة داخل التذكرة. */
    public function messages()
    {
        return $this->hasMany(CenterSupportMessage::class, 'ticket_id');
    }
}
