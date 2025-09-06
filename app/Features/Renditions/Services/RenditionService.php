<?php

namespace App\Features\Renditions\Services;

use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Services\Interfaces\RenditionServiceInterface;
use App\Http\Helpers\TemporaryAssetUrlHelper;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RenditionService implements RenditionServiceInterface
{
    public function generateTemporaryCoverPhotoLink(Rendition $rendition)
    {
        $key = "rendition_cover_photo_{$rendition->id}_temporary_url";
        $s3Expiration = Carbon::now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
        $cacheExpiration = Carbon::now()->addHours(config('cache-durations.resource_cache_hours', 6));
        $disk = config('shakewell-parser.s3');
        $path = $rendition->cover_photo_path;

        return TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $path, $cacheExpiration);
    }

    public function updateCoverPhoto(Rendition $rendition, UploadedFile $file)
    {
        $fileName = uniqid('cover_') . '.' . $file->getClientOriginalExtension();
        $filePath = "cover_photos/{$fileName}";

        Storage::disk(config('shakewell-parser.s3'))
            ->put($filePath, file_get_contents($file));

        $rendition->update(['cover_photo_path' => $filePath]);

        return $rendition;
    }
}
