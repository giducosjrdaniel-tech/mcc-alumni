<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'batch',
        'department',
        'course',
        'graduation_year',
        'employment_status',
        'position',
        'company',
        'field_of_work',
        'address',
        'city',
        'state',
        'country',
        'linkedin_profile',
        'profile_picture',
        'email_verified',
        'reset_token_hash',
        'reset_token_expires_at',
        'otp_code',
        'otp_expires_at',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
        'email_verified' => 'boolean',
        'reset_token_expires_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_participation', 'alumni_id', 'event_id');
    }

    public function surveyAnswers()
    {
        return $this->hasMany(SurveyAnswer::class);
    }

    /**
     * Scopes
     */
    public function scopeEmployed($query)
    {
        return $query->where('employment_status', 'Employed');
    }

    public function scopeUnemployed($query)
    {
        return $query->where('employment_status', 'Unemployed');
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    public function scopeByBatch($query, $batch)
    {
        return $query->where('batch', $batch);
    }

    public function scopeVerified($query)
    {
        return $query->where('email_verified', true);
    }
}
