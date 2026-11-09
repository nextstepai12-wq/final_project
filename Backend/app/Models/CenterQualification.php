<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/** نموذج مؤهل تابع لمركز. */
class CenterQualification extends Model
{
    use HasFactory;
    protected $table = 'center_qualifications';
    protected $guarded = [];
}
