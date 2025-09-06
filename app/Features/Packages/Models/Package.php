<?php

namespace App\Features\Packages\Models;

use App\Features\Packages\Models\Traits\PackageRelationTrait;
use App\Http\Helpers\TemporaryAssetUrlHelper;
use App\Http\Traits\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Package extends BaseModel
{
    use PackageRelationTrait,
        HasUuids;

    public function getFileTemporaryUrlAttribute(): string
    {
        $key = "package_{$this->id}_file_temporary_url";
        $s3Expiration = Carbon::now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
        $cacheExpiration = Carbon::now()->addHours(config('cache-durations.resource_cache_hours', 6));
        $disk = config('shakewell-parser.s3');

        return TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $this->file_path, $cacheExpiration);
    }
}
