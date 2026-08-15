<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventComment extends Comment
{
    protected $table = 'event_comments';

    public function ownerColumn(): string
    {
        return 'event_id';
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}
