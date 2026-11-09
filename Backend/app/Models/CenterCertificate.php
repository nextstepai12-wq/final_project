<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/** نموذج شهادة مرتبطة بتسجيل ودورة مركز. */
class CenterCertificate extends Model
{
    use HasFactory;
    protected $table = 'center_certificates';
    protected $guarded = [];

    /** التسجيل الذي صدرت عنه الشهادة. */
    public function enrollment()
    {
        return $this->belongsTo(CenterEnrollment::class, 'center_enrollment_id');
    }
}
