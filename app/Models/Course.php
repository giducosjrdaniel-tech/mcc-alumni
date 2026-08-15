<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $table = 'course';

    protected $fillable = ['course_name', 'courCode', 'department'];

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumni::class, 'course');
    }

    public function getLabelAttribute(): string
    {
        return $this->courCode ? "{$this->courCode} — {$this->course_name}" : $this->course_name;
    }
}
