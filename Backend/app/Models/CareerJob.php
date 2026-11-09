<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CareerJob extends Model
{
    protected $table = 'career_jobs';
    public $timestamps = false;
    protected $guarded = ['*'];          // جدول المهندس: قراءة فقط
    protected $hidden = ['raw_data', 'duplicate_hash', 'processing_error'];

    protected $casts = [
        'expires_at'       => 'datetime',
        'source_posted_at' => 'datetime',
        'fetched_at'       => 'datetime',
    ];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('status', 'active')
            ->where('processing_status', 'ready')
            ->where(fn ($w) => $w->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->whereDoesntHave('review', fn ($r) => $r->where('status', 'hidden'));
    }

    public function review(): HasOne
    {
        return $this->hasOne(JobAdminReview::class, 'job_id');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(JobSource::class, 'source_id');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'job_skills', 'job_id', 'skill_id')
            ->withPivot(['requirement_type', 'is_mandatory', 'importance']);
    }

    /** رابط تقديم آمن: http/https فقط */
    public function getSafeApplyUrlAttribute(): ?string
    {
        $url = $this->application_url ?: $this->original_url;

        return $url && preg_match('#^https?://#i', $url) ? $url : null;
    }

    /** وصف نظيف، أو null إذا كان ضوضاء قوائم الموقع */
    public function getCleanDescriptionAttribute(): ?string
    {
        $text = strip_tags((string) ($this->normalized_description ?: $this->description));

        if (str_contains($text, 'معرض قوالب السيرة') || str_contains($text, 'تسجيل الدخول')) {
            return null;
        }

        $text = trim(preg_replace('/\s{2,}/u', ' ', $text));

        return mb_strlen($text) >= 80 ? $text : null;
    }
}
