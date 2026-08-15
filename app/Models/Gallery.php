<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;

    protected $table = 'gallery';

    protected $fillable = [
        'gallery_name', 'image_url', 'user_id', 'delete_gallery', 'created_on', 'views',
    ];

    protected function casts(): array
    {
        return [
            'delete_gallery' => 'boolean',
            'views' => 'integer',
        ];
    }

    /** Photos inside this album. */
    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class, 'gallery_id');
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/placeholder.png');
    }
}
