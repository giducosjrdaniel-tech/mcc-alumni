<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin';

    protected $fillable = [
        'user',
        'password',
        'firstname',
        'lastname',
        'image_url',
        'phone',
        'lockscreen',
        'toggle_sidebar',
        'mfa',
        'token',
        'token_url',
        'notification_timestamp',
        'created_on',
    ];

    protected $hidden = ['password', 'remember_token', 'token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'lockscreen' => 'boolean',
            'toggle_sidebar' => 'boolean',
            'mfa' => 'boolean',
            'notification_timestamp' => 'datetime',
            'created_on' => 'datetime',
        ];
    }

    /**
     * The legacy login form posts a username, not an email.
     */
    public function getAuthIdentifierName(): string
    {
        return 'user';
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->firstname} {$this->lastname}") ?: $this->user;
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->image_url
            ? asset('storage/'.ltrim($this->image_url, '/'))
            : asset('assets/img/profile.png');
    }
}
