<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventParticipation extends Model
{
    use HasFactory;

    protected $table = 'event_participation';

    protected $fillable = [
        'event_id',
        'alumni_id',
        'participation_date',
        'status',
    ];

    protected $casts = [
        'participation_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}
