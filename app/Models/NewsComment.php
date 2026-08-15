<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsComment extends Comment
{
    protected $table = 'news_comments';

    public function ownerColumn(): string
    {
        return 'news_id';
    }

    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class, 'news_id');
    }
}
