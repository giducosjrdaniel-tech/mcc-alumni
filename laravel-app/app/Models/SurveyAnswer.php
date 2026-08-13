<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SurveyAnswer extends Model
{
    use HasFactory;

    protected $table = 'survey_answers';

    protected $fillable = [
        'survey_id',
        'alumni_id',
        'question_number',
        'answer_text',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}
