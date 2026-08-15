<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $table = 'questions';

    protected $fillable = [
        'question', 'frm_option', 'type', 'survey_set_unique_id', 'date_create',
    ];

    protected function casts(): array
    {
        return ['frm_option' => 'array'];
    }

    public function surveySet(): BelongsTo
    {
        return $this->belongsTo(SurveySet::class, 'survey_set_unique_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    /** Question types the survey builder can render. */
    public const TYPES = [
        'text' => 'Short answer',
        'textarea' => 'Paragraph',
        'radio' => 'Multiple choice (one)',
        'checkbox' => 'Checkboxes (many)',
        'select' => 'Dropdown',
    ];

    public function expectsOptions(): bool
    {
        return in_array($this->type, ['radio', 'checkbox', 'select'], true);
    }

    public function acceptsMultiple(): bool
    {
        return $this->type === 'checkbox';
    }

    /**
     * Tally answers per choice, for the survey report charts.
     *
     * @return array<string, int>
     */
    public function optionTally(): array
    {
        $tally = array_fill_keys($this->frm_option ?? [], 0);

        foreach ($this->answers()->pluck('answer') as $answer) {
            $decoded = json_decode((string) $answer, true);
            $values = is_array($decoded) ? $decoded : [$answer];

            foreach ($values as $value) {
                if (array_key_exists($value, $tally)) {
                    $tally[$value]++;
                }
            }
        }

        return $tally;
    }
}
