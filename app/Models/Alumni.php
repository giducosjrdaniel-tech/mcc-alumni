<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Alumni extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'alumni';

    protected $fillable = [
        'firstname', 'lastname', 'middlename', 'auxiliaryname',
        'birthdate', 'civilstatus', 'gender',
        'addressline1', 'city', 'state', 'zipcode', 'contactnumber',
        'email', 'password', 'studentid', 'course', 'batch',
        'work_status', 'work_classification', 'field_of_work', 'company', 'position',
        'image_url', 'cover_photo', 'bio',
        'forms_completed', 'verified', 'email_verified',
        'otp_code', 'otp_expires_at',
        'reset_token_hash', 'reset_token_expires_at', 'verification_token',
        'notification_check',
    ];

    protected $hidden = [
        'password', 'remember_token', 'otp_code',
        'reset_token_hash', 'verification_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'birthdate' => 'date',
            'forms_completed' => 'boolean',
            'verified' => 'boolean',
            'email_verified' => 'boolean',
            'otp_expires_at' => 'datetime',
            'reset_token_expires_at' => 'datetime',
            'notification_check' => 'datetime',
        ];
    }

    // ---------------------------------------------------------------- relations

    public function courseRef(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course');
    }

    public function batchRef(): BelongsTo
    {
        return $this->belongsTo(BatchYr::class, 'batch');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(EventParticipation::class, 'alumni_id');
    }

    public function surveyLogs(): HasMany
    {
        return $this->hasMany(SurveyLog::class, 'alumni_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'alumni_id');
    }

    public function forums(): HasMany
    {
        return $this->hasMany(Forum::class, 'alumniId');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'senderId');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiverId');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'alumni_id');
    }

    // ------------------------------------------------------------------ scopes

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            foreach (['firstname', 'lastname', 'middlename', 'email', 'studentid', 'company', 'position'] as $column) {
                $q->orWhere($column, 'like', "%{$term}%");
            }
        });
    }

    /**
     * Apply the batch / course / employment filters shared by the alumni list,
     * the Alumni Status page and the report builders.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['batch'] ?? null, fn (Builder $q, $v) => $q->where('batch', $v))
            ->when($filters['course'] ?? null, fn (Builder $q, $v) => $q->where('course', $v))
            ->when($filters['gender'] ?? null, fn (Builder $q, $v) => $q->where('gender', $v))
            ->when($filters['work_status'] ?? null, fn (Builder $q, $v) => $q->where('work_status', $v))
            ->when($filters['work_classification'] ?? null, fn (Builder $q, $v) => $q->where('work_classification', $v))
            ->when($filters['field_of_work'] ?? null, fn (Builder $q, $v) => $q->where('field_of_work', $v));
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verified', true);
    }

    // ------------------------------------------------------------- accessors

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->firstname,
            $this->middlename,
            $this->lastname,
            $this->auxiliaryname,
        ])));
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/profile.png');
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->cover_photo
            ? asset('storage/'.ltrim($this->cover_photo, '/'))
            : asset('assets/img/cover-default.jpg');
    }

    public function hasCompletedSurvey(int $surveyId): bool
    {
        return $this->surveyLogs()->where('survey_id', $surveyId)->exists();
    }
}
