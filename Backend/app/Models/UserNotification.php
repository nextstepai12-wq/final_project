<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    protected $fillable = [
        'user_id', 'category', 'title', 'description', 'url', 'meta', 'read_at',
    ];

    protected $casts = [
        'meta'    => 'array',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $q): Builder
    {
        return $q->whereNull('read_at');
    }

    public function scopeForUser(Builder $q, int $userId): Builder
    {
        return $q->where('user_id', $userId);
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead(): void
    {
        if (!$this->read_at) {
            $this->update(['read_at' => now()]);
        }
    }

    /** إرسال إشعار لمستخدم واحد */
    public static function notify(
        int $userId,
        string $category,
        string $title,
        ?string $description = null,
        ?string $url = null,
        array $meta = []
    ): self {
        return static::create([
            'user_id'     => $userId,
            'category'    => $category,
            'title'       => $title,
            'description' => $description,
            'url'         => $url,
            'meta'        => $meta ?: null,
        ]);
    }

    /** إرسال إشعار لعدة مستخدمين دفعة وحدة */
    public static function notifyMany(
        iterable $userIds,
        string $category,
        string $title,
        ?string $description = null,
        ?string $url = null,
        array $meta = []
    ): void {
        $now  = now();
        $rows = [];

        foreach ($userIds as $id) {
            $rows[] = [
                'user_id'     => $id,
                'category'    => $category,
                'title'       => $title,
                'description' => $description,
                'url'         => $url,
                'meta'        => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            static::insert($chunk);
        }
    }
}
