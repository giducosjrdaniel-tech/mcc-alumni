<?php

namespace App\Models;

use App\Models\Concerns\HasReactions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Shared behaviour for news, event, job and forum comments.
 *
 * Each subclass only declares its table and the column naming the content it
 * belongs to. Replies are rows on the same table with parent_id set, which is
 * the relational form of the legacy "<table>/{id}/replies" nesting.
 */
abstract class Comment extends Model
{
    use HasReactions;

    protected $fillable = [
        'alumni_id', 'comment', 'date_commented', 'date_replied',
        'heart_count', 'liked_by', 'parent_id',
    ];

    protected function casts(): array
    {
        return [
            'liked_by' => 'array',
            'heart_count' => 'integer',
        ];
    }

    /** Column holding the id of the commented-on content. */
    abstract public function ownerColumn(): string;

    /**
     * The owner column varies per subclass, so it is appended here rather than
     * repeated in every child's $fillable.
     */
    public function getFillable(): array
    {
        return [...parent::getFillable(), $this->ownerColumn()];
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(static::class, 'parent_id')->oldest('id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, 'parent_id');
    }

    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }
}
