<?php

namespace App\Models;

use App\Models\Concerns\HasReactions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Forum extends Model
{
    use HasReactions;

    protected $table = 'forum';

    protected $fillable = [
        'forumName', 'forumDescription', 'alumniId', 'createdAt', 'heart_count', 'liked_by',
    ];

    protected function casts(): array
    {
        return [
            'liked_by' => 'array',
            'heart_count' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumniId');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ForumComment::class, 'forum_id')->whereNull('parent_id')->latest('id');
    }
}
