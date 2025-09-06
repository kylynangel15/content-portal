<?php

namespace App\Http\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class TemporaryAssetUrlHelper
{
    /**
     * Get a temporary S3 URL with proper cache expiration handling
     * 
     * @param string $key Cache key for storing the URL
     * @param Carbon $s3Expiration When the S3 URL should expire
     * @param string $disk Storage disk to use
     * @param string $path Path to the file
     * @param Carbon|null $cacheExpiration When to expire the cached URL (defaults to shorter than S3 expiration)
     * @return string The temporary URL
     */
    public static function get(
        string $key, 
        Carbon $s3Expiration,
        string $disk, 
        string $path,
        ?Carbon $cacheExpiration = null
    ): string {
        // If no cache expiration provided, use a shorter duration than S3 expiration
        if ($cacheExpiration === null) {
            $cacheHours = config('cache-durations.resource_cache_hours', 6);
            $cacheExpiration = now()->addHours($cacheHours);
        }

        return Cache::remember(
            $key,
            $cacheExpiration,
            fn () => Storage::disk($disk)->temporaryUrl($path, $s3Expiration)
        );
    }

    /**
     * Legacy method for backward compatibility
     * 
     * @deprecated Use get() with separate cache and S3 expiration times
     */
    public static function getLegacy(
        string $key, 
        Carbon $expiration,
        string $disk, 
        string $path, 
    ): string {
        return self::get($key, $expiration, $disk, $path, $expiration);
    }
}
