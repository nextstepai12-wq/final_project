<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CenterCourse extends Model
{
    use HasFactory;

    protected $table = 'center_courses';
    protected $guarded = [];





    public function center(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(Center::class, 'center_id');
}
}
