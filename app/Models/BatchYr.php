<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchYr extends Model
{
    protected $table = 'batch_yr';

    protected $fillable = ['batch_yrs'];

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumni::class, 'batch');
    }
}
