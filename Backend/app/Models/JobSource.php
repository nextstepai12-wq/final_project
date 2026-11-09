<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSource extends Model
{
    protected $table = 'job_sources';
    public $timestamps = false;
    protected $guarded = ['*'];
}
