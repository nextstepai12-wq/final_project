<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CenterPayment extends Model
{
    use HasFactory;
    protected $table = 'center_payments';
    protected $guarded = [];
}
