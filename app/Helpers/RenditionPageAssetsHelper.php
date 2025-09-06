<?php

namespace App\Helpers;

use App\Http\Helpers\TemporaryAssetUrlHelper;

class RenditionPageAssetsHelper
{
    public static function setImages(string $htmlString): string
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($htmlString);

        foreach ($dom->getElementsByTagName('img') as $img) {
            $assetPath = $img->getAttribute('asset-path');
            $tempUrl = null;

            if (! empty($assetPath)) {
                $key = "rendition-page-asset-{$assetPath}";
                $s3Expiration = now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
                $cacheExpiration = now()->addHours(config('cache-durations.resource_cache_hours', 6));
                $disk = config('shakewell-parser.s3');

                $tempUrl = TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $assetPath, $cacheExpiration);
            }

            $img->setAttribute('src', $tempUrl);
        }

        $htmlString = json_encode($dom->saveHTML());

        return json_decode($htmlString);
    }
}