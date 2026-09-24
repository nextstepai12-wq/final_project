<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationVerificationCode extends Model
{
    protected $fillable = [
        'organization_invitation_id',
        'email',
        'code',
        'code_expires_at',
        'verify_token',
        'verify_token_expires_at',
        'verified_at',
    ];

    protected $casts = [
        'code_expires_at' => 'datetime',
        'verify_token_expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function invitation()
    {
        return $this->belongsTo(OrganizationInvitation::class, 'organization_invitation_id');
    }
}
