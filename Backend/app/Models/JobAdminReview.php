<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobAdminReview extends Model
{
    protected $table = 'job_admin_reviews';

    protected $fillable = ['job_id', 'status', 'note', 'reviewed_by', 'reviewed_at'];

    protected $casts = ['reviewed_at' => 'datetime'];
}
