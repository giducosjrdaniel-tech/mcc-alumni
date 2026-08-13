<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Survey extends Model
{
    use HasFactory;

    protected $table = 'survey_set';

    protected $fillable = [
        'survey_title',
        'description',
        'created_by',
        'created_date',
        'deadline',
        'status',
    ];

    protected $casts = [
        'created_date' => 'date',
        'deadline' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function answers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active')
                     ->where('deadline', '>=', now()->toDateString());
    }

    public function scopeClosed($query)
    {
        return $query->where('deadline', '<', now()->toDateString());
    }
}
