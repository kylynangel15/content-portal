<?php

namespace App\Features\Watermarks\Services;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Services\Interfaces\WatermarkPublicationServiceInterface;
use App\Features\Watermarks\Services\Interfaces\WatermarkServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class WatermarkService implements WatermarkServiceInterface
{
    public function __construct(
        private readonly WatermarkPublicationServiceInterface $watermarkPublicationService
    ) {
    }

    public function index(array $parameters)
    {
        $query = Watermark::query()->where('is_default', false);
        return SearchModelHelper::getResults($query, $parameters);
    }

    public function store(array $payload)
    {
        $data = $this->processWatermarkData($payload);

        $watermark = Watermark::create($data);

        if (array_key_exists('publication_ids', $payload)) {
            $this->watermarkPublicationService->sync($watermark, $payload['publication_ids']);
        }

        return $watermark;
    }

    /**
     * Process watermark data including image upload if present
     */
    private function processWatermarkData(array $payload): array
    {
        $data = $payload;

        $data = array_filter($data, fn ($value) => !is_null($value));

        if (isset($payload['image']) && $payload['image'] instanceof UploadedFile) {
            // Store the image in the S3 bucket with public visibility
            $s3Disk = Config::get('shakewell-parser.s3', 's3');
            $path = $payload['image']->store('watermarks', [
                'disk' => $s3Disk,
                'visibility' => 'public'
            ]);

            $data['image_path'] = $path;
            unset($data['image']);
        }

        return $data;
    }

    public function update(array $payload, Watermark $watermark)
    {
        $data = $this->processWatermarkData($payload);

        /** if the watermark is changed from image to text, set image_path to null */
        if ($watermark->type === 'image' && $payload['type'] === 'text') {
            $data['image_path'] = null;
        }

        $watermark->update($data);

        if (array_key_exists('publication_ids', $payload)) {
            $this->watermarkPublicationService->sync($watermark->refresh(), $payload['publication_ids']);
        }

        CacheHelper::flushModelsCache($watermark->publications, 'publication-rendition-pages', 'resource');

        return $watermark->refresh();
    }

    /**
     * Delete a watermark
     */
    public function delete(Watermark $watermark): bool
    {
        $this->deleteWatermarkImage($watermark);

        return $watermark->delete();
    }

    /**
     * Delete the image file associated with a watermark
     */
    private function deleteWatermarkImage(Watermark $watermark): void
    {
        if (! empty($watermark->image_path)) {
            $s3Disk = Config::get('shakewell-parser.s3', 's3');
            Storage::disk($s3Disk)->delete($watermark->image_path);

            Cache::forget("watermark_{$watermark->id}_image_url");
        }
    }
}
