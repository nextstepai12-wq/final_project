<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
class OrganizationInvitation extends Model
{
 protected $fillable = [
    'organization_type',
    'organization_id',
    'user_id',
    'name',
    'email',
    'role',
    'token_hash',
    'invited_by',
    'expires_at',
    'accepted_at',
    'status',
];

    protected $hidden = [
        'token_hash',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }




    public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}











////////////// للتحربةى









}
