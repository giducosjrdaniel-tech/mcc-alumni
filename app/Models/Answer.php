<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    protected $table = 'answers';

    protected $fillable = [
        'survey_id', 'alumni_id', 'question_id', 'answer', 'date_created',
    ];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(SurveySet::class, 'survey_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    /**
     * Checkbox answers are stored JSON-encoded; everything else is plain text.
     */
    public function getDisplayValueAttribute(): string
    {
        $decoded = json_decode((string) $this->answer, true);

        return is_array($decoded) ? implode(', ', $decoded) : (string) $this->answer;
    }
}
