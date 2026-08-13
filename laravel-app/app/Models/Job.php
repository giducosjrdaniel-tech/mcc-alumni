<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job';

    protected $fillable = [
        'job_title',
        'company',
        'description',
        'location',
        'job_type',
        'salary_range',
        'requirements',
        'posted_by',
        'posted_date',
        'deadline',
        'status',
    ];

    protected $casts = [
        'posted_date' => 'date',
        'deadline' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active')
                     ->where('deadline', '>=', now()->toDateString());
    }

    public function scopeByCompany($query, $company)
    {
        return $query->where('company', $company);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('posted_date', '>=', now()->subDays($days)->toDateString())
                     ->orderBy('posted_date', 'desc');
    }
}
