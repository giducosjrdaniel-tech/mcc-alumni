<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyLog extends Model
{
    protected $table = 'survey_log';

    protected $fillable = ['alumni_id', 'survey_id', 'completion_date', 'status'];

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(SurveySet::class, 'survey_id');
    }
}
