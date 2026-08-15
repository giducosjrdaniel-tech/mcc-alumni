<?php

namespace App\Models;

use App\Models\Concerns\HasReactions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasReactions, SoftDeletes;

    protected $table = 'event';

    protected $fillable = [
        'event_title', 'event_venue', 'event_date', 'event_author', 'event_description',
        'image_url', 'event_invited', 'course_invited', 'event_created',
        'heart_count', 'liked_by', 'views',
    ];

    protected function casts(): array
    {
        return [
            'event_invited' => 'array',
            'course_invited' => 'array',
            'liked_by' => 'array',
            'heart_count' => 'integer',
            'views' => 'integer',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(EventComment::class, 'event_id')->whereNull('parent_id')->latest('id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(EventParticipation::class, 'event_id');
    }

    /**
     * An event is visible to an alumni when no audience was set, or when the
     * alumni's batch or course is among the invited selections.
     */
    public function scopeVisibleTo(Builder $query, ?Alumni $alumni): Builder
    {
        if (! $alumni) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($alumni) {
            $q->whereNull('event_invited')
                ->orWhereJsonLength('event_invited', 0)
                ->orWhereJsonContains('event_invited', (string) $alumni->batch)
                ->orWhereJsonContains('course_invited', (string) $alumni->course);
        });
    }

    public function isAttending(?int $alumniId): bool
    {
        return $alumniId !== null
            && $this->participations()->where('alumni_id', $alumniId)->exists();
    }

    public function getImageUrlFullAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/placeholder.png');
    }
}
