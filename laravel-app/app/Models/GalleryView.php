<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GalleryView extends Model
{
    use HasFactory;

    protected $table = 'gallery_view';

    protected $fillable = [
        'gallery_id',
        'image_path',
        'image_title',
        'image_description',
        'uploaded_date',
    ];

    protected $casts = [
        'uploaded_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }
}
