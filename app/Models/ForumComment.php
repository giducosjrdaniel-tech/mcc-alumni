<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumComment extends Comment
{
    protected $table = 'forum_comments';

    public function ownerColumn(): string
    {
        return 'forum_id';
    }

    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class, 'forum_id');
    }
}
