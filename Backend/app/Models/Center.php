<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Center extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'name_en',
        'city',
        'address',
        'phone',
        'website',
        'commercial_registration',
        'vat_number',
        'logo_path',
        'cover_image_path',
        'email',
        'whatsapp',
        'country',
        'social_twitter',
        'social_linkedin',
        'social_youtube',
        'social_instagram',
        'tvtc_license_number',
        'zatca_tax_number',
        'description',
        'license_number',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // علاقة المستخدمين الإداريين المرتبطين بالمركز.
    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'center_admin');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(CenterCourse::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(CenterStudent::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CenterReview::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(CenterCertificate::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(CenterPayment::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CenterEnrollment::class);
    }
}
