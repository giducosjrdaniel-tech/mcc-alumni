<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobComment extends Comment
{
    protected $table = 'job_comments';

    public function ownerColumn(): string
    {
        return 'job_id';
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id');
    }
}
