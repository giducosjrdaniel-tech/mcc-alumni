<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedIp extends Model
{
    protected $table = 'blocked_ips';

    protected $fillable = ['ip_address', 'reason'];

    public static function blocks(?string $ip): bool
    {
        return $ip !== null && static::where('ip_address', $ip)->exists();
    }
}
