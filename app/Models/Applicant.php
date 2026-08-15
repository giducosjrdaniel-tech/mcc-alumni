<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Applicant extends Model
{
    protected $table = 'applicant';

    protected $fillable = [
        'unique_id', 'id_number', 'fullname', 'email', 'password', 'admission',
        'is_verified', 'alumni_id', 'contact', 'dob', 'year_graduated',
        'program_graduated', 'address', 'sex',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }
}
