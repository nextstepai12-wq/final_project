<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/** نموذج خصم تابع لمركز. */
class CenterDiscount extends Model
{
    use HasFactory;
    protected $table = 'center_discounts';
    protected $guarded = [];
}
