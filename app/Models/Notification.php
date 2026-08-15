<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * In-app notifications shown in the alumni portal bell menu.
 */
class Notification extends Model
{
    protected $table = 'notification_log';

    protected $fillable = [
        'alumni_id', 'source_type', 'source_id', 'title', 'message', 'is_read',
    ];

    protected function casts(): array
    {
        return ['is_read' => 'boolean'];
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    /**
     * Fan a new piece of content out to every alumni who should see it.
     *
     * @param  \Illuminate\Support\Collection<int, int>|array<int, int>  $alumniIds
     */
    public static function fanOut(iterable $alumniIds, string $sourceType, int $sourceId, string $title, string $message): void
    {
        $now = now();
        $rows = [];

        foreach ($alumniIds as $id) {
            $rows[] = [
                'alumni_id' => $id,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            static::insert($chunk);
        }
    }

    public function getUrlAttribute(): string
    {
        return match ($this->source_type) {
            'news' => route('portal.news.show', $this->source_id),
            'event' => route('portal.events.show', $this->source_id),
            'job' => route('portal.jobs.show', $this->source_id),
            'survey' => route('portal.surveys.show', $this->source_id),
            'gallery' => route('portal.gallery.show', $this->source_id),
            default => route('portal.feed'),
        };
    }
}
