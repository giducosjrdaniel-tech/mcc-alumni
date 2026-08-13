<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';

    protected $fillable = [
        'event_name',
        'description',
        'event_date',
        'event_time',
        'location',
        'organizer',
        'capacity',
        'status',
        'image_path',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'time',
        'capacity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function alumni()
    {
        return $this->belongsToMany(Alumni::class, 'event_participation', 'event_id', 'alumni_id');
    }

    public function participations()
    {
        return $this->hasMany(EventParticipation::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    /**
     * Scopes
     */
    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString())
                     ->orderBy('event_date', 'asc');
    }

    public function scopePast($query)
    {
        return $query->where('event_date', '<', now()->toDateString())
                     ->orderBy('event_date', 'desc');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
