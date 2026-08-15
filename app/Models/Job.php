<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use SoftDeletes;

    protected $table = 'job';

    protected $fillable = [
        'job_title', 'company_name', 'job_description', 'expertise_specification',
        'about_the_role', 'status', 'work_time', 'location', 'salary_range',
        'job_categories', 'image_path', 'logo_path', 'job_created', 'views',
    ];

    protected function casts(): array
    {
        return ['views' => 'integer'];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(JobComment::class, 'job_id')->whereNull('parent_id')->latest('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'Active');
    }

    public function getImageUrlFullAttribute(): string
    {
        return $this->image_path
            ? asset('storage/'.ltrim($this->image_path, '/'))
            : asset('assets/img/placeholder.png');
    }

    public function getLogoUrlFullAttribute(): string
    {
        return $this->logo_path
            ? asset('storage/'.ltrim($this->logo_path, '/'))
            : asset('assets/img/company.png');
    }
}
