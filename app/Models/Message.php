<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $table = 'messages';

    protected $fillable = ['senderId', 'receiverId', 'content', 'timestamp', 'message_active'];

    protected function casts(): array
    {
        return ['message_active' => 'boolean'];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'senderId');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'receiverId');
    }

    /** Both directions of a one-to-one conversation. */
    public function scopeBetween(Builder $query, int $a, int $b): Builder
    {
        return $query->where(function (Builder $q) use ($a, $b) {
            $q->where(fn (Builder $x) => $x->where('senderId', $a)->where('receiverId', $b))
                ->orWhere(fn (Builder $x) => $x->where('senderId', $b)->where('receiverId', $a));
        });
    }

    public function scopeUnreadFor(Builder $query, int $alumniId): Builder
    {
        return $query->where('receiverId', $alumniId)->where('message_active', false);
    }
}
