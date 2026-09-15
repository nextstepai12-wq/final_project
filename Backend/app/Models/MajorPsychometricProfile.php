<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MajorPsychometricProfile extends Model
{
    protected $fillable = [
        'major_id',
        'family_code',
        'family_group',
        'secondary_family_groups',
        'trait_analytical',
        'trait_technical',
        'trait_creative',
        'trait_practical',
        'trait_communicative',
        'trait_leadership',
        'trait_humanitarian',
        'trait_precision',
        'target_analytical',
        'target_technical',
        'target_creative',
        'target_practical',
        'target_communicative',
        'target_leadership',
        'target_humanitarian',
        'target_precision',
    ];

    protected $casts = [
        'secondary_family_groups' => 'array',
    ];

    /**
     * علاقة التبعية: هذا البروفايل يتبع لتخصص أكاديمي واحد.
     */
    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}
