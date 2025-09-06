<?php

namespace App\Features\Publications\Helpers;

use App\Features\Publications\Models\Publication;
use App\Http\Helpers\TemporaryAssetUrlHelper;

class GenerateTemporaryCoverPhotoLink
{
    public static function generate(Publication $publication): ?string
    {
        $path = $publication->custom_cover_photo_path;
        if ($path) return self::getTemporaryLink($publication, $path);

        $path = self::getRenditionCoverPhotoPath($publication);
        if ($path) return self::getTemporaryLink($publication, $path);

        return null;
    }

    private static function getRenditionCoverPhotoPath(Publication $publication): ?string
    {
        $version = $publication->currentVersion;
        return $version?->renditions()->first()?->cover_photo_path;
    }

    private static function getCacheKey(Publication $publication): string
    {
        return "publication_{$publication->id}_cover_photo_url";
    }

    private static function getTemporaryLink(Publication $publication, string $path): string
    {
        $key = self::getCacheKey($publication);
        $s3Expiration = now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
        $cacheExpiration = now()->addHours(config('cache-durations.resource_cache_hours', 6));
        $disk = config('shakewell-parser.s3');

        return TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $path, $cacheExpiration);
    }
}
