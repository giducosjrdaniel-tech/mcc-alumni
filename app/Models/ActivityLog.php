<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Audit trail shown on the admin Logs/timeline page. The legacy app wrote
 * failed-login forensics here (ip, browser, device, geo) alongside CRUD events.
 */
class ActivityLog extends Model
{
    protected $table = 'logs';

    protected $fillable = [
        'ip', 'timestamp', 'attempts', 'username',
        'browser', 'device', 'type', 'latitude', 'longitude', 'details',
    ];

    protected function casts(): array
    {
        return ['attempts' => 'integer'];
    }

    public static function record(string $type, array $attributes = []): self
    {
        $request = request();
        $agent = $request?->userAgent() ?? '';

        return static::create(array_merge([
            'type' => $type,
            'ip' => $request?->ip(),
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'browser' => static::browserFrom($agent),
            'device' => static::deviceFrom($agent),
        ], $attributes));
    }

    protected static function browserFrom(string $agent): string
    {
        return match (true) {
            str_contains($agent, 'Edg') => 'Edge',
            str_contains($agent, 'OPR'), str_contains($agent, 'Opera') => 'Opera',
            str_contains($agent, 'Firefox') => 'Firefox',
            str_contains($agent, 'Chrome') => 'Chrome',
            str_contains($agent, 'Safari') => 'Safari',
            default => 'Unknown',
        };
    }

    protected static function deviceFrom(string $agent): string
    {
        return match (true) {
            str_contains($agent, 'Android') => 'Android',
            (bool) preg_match('/iPhone|iPad|iPod/', $agent) => 'iOS',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Macintosh') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'Unknown',
        };
    }
}
