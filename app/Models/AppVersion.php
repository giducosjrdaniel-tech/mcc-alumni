<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Published builds of the companion Android app.
 */
class AppVersion extends Model
{
    protected $table = 'application';

    protected $fillable = ['version', 'apk_file_path', 'timestamp'];

    public function getDownloadUrlAttribute(): ?string
    {
        return $this->apk_file_path
            ? asset('storage/'.ltrim($this->apk_file_path, '/'))
            : null;
    }
}
