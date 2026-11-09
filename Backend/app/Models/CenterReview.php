<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CenterReview extends Model
{
    use HasFactory;
    protected $table = 'center_reviews';
    protected $guarded = [];

    protected $casts = [
        'rating' => 'integer',
    ];
}
