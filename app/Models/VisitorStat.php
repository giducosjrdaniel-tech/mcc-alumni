<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One row per calendar day, incremented by the public pages.
 */
class VisitorStat extends Model
{
    protected $table = 'track_visitors';

    protected $fillable = ['date', 'count'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'count' => 'integer',
        ];
    }

    public static function hit(): void
    {
        $today = now()->toDateString();

        if (static::where('date', $today)->increment('count') === 0) {
            // First visit of the day. A concurrent request may have won the
            // race, in which case the unique index rejects this insert and we
            // just increment the row it created.
            try {
                static::create(['date' => $today, 'count' => 1]);
            } catch (\Illuminate\Database\UniqueConstraintViolationException) {
                static::where('date', $today)->increment('count');
            }
        }
    }
}
