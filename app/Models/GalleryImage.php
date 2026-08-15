<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryImage extends Model
{
    protected $table = 'gallery_view';

    protected $fillable = ['gallery_id', 'image_url'];

    public function gallery(): BelongsTo
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }

    public function getUrlAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/placeholder.png');
    }
}
