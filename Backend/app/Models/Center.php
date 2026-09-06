<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Center extends Model
{
    protected $fillable = [
        'name',
        'city',
        // ضيفي أي عمود تاني موجود فعلياً بالجدول
    ];

    // علاقة: المركز إله أدمن واحد أو أكتر
    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'center_admin');
    }
}
