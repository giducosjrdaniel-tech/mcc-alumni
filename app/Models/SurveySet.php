<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveySet extends Model
{
    use SoftDeletes;

    protected $table = 'survey_set';

    protected $fillable = [
        'survey_title', 'survey_desc', 'survey_batch', 'survey_courses',
        'survey_start', 'survey_end', 'surveys_created',
    ];

    protected function casts(): array
    {
        return [
            'survey_batch' => 'array',
            'survey_courses' => 'array',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'survey_set_unique_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'survey_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SurveyLog::class, 'survey_id');
    }

    /**
     * Surveys targeted at this alumni's batch or course, and still open.
     */
    public function scopeAvailableTo(Builder $query, Alumni $alumni): Builder
    {
        return $query
            ->where(function (Builder $q) use ($alumni) {
                $q->whereNull('survey_batch')
                    ->orWhereJsonLength('survey_batch', 0)
                    ->orWhereJsonContains('survey_batch', (string) $alumni->batch)
                    ->orWhereJsonContains('survey_courses', (string) $alumni->course);
            })
            ->where(fn (Builder $q) => $q->whereNull('survey_end')->orWhereDate('survey_end', '>=', now()));
    }

    public function isOpen(): bool
    {
        return blank($this->survey_end) || $this->survey_end >= now()->toDateString();
    }

    public function getResponseCountAttribute(): int
    {
        return $this->logs()->count();
    }
}
