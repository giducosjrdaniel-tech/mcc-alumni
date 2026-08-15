<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Stores uploads on the `public` disk and returns the disk-relative path that
 * gets written to the database. Views resolve it with asset('storage/...').
 */
class Upload
{
    /**
     * @param  string|null  $replacing  path of a file to delete once the new one is stored
     */
    public static function image(?UploadedFile $file, string $folder, ?string $replacing = null): ?string
    {
        if (! $file) {
            return $replacing;
        }

        $path = $file->store($folder, 'public');

        if ($replacing) {
            static::remove($replacing);
        }

        return $path;
    }

    public static function file(?UploadedFile $file, string $folder, ?string $replacing = null): ?string
    {
        return static::image($file, $folder, $replacing);
    }

    public static function remove(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
