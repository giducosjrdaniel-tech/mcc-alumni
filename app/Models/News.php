<?php

namespace App\Models;

use App\Models\Concerns\HasReactions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasReactions, SoftDeletes;

    protected $table = 'news';

    protected $fillable = [
        'news_title', 'news_author', 'news_description',
        'image_url', 'news_created', 'heart_count', 'liked_by', 'views',
    ];

    protected function casts(): array
    {
        return [
            'liked_by' => 'array',
            'heart_count' => 'integer',
            'views' => 'integer',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(NewsComment::class, 'news_id')->whereNull('parent_id')->latest('id');
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(NewsComment::class, 'news_id');
    }

    public function getImageUrlFullAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/placeholder.png');
    }

    public function getExcerptAttribute(): string
    {
        return str(strip_tags((string) $this->news_description))->limit(160)->toString();
    }
}
