<?php

namespace App\Features\Renditions\Models;

use App\Http\Helpers\TemporaryAssetUrlHelper;
use App\Http\Traits\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RenditionAsset extends BaseModel
{
    use HasUuids;

    public function rendition()
    {
        return $this->belongsTo(Rendition::class);
    }

    protected $appends = [
        'temporary_url'
    ];

    public function getTemporaryUrlAttribute()
    {
        $key = "rendition_asset_{$this->id}_temporary_url";
        $s3Expiration = Carbon::now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
        $cacheExpiration = Carbon::now()->addHours(config('cache-durations.resource_cache_hours', 6));
        $disk = config('shakewell-parser.s3');
        $path = "{$this->file_path}/{$this->file_name}";

        return TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $path, $cacheExpiration);
    }
}
