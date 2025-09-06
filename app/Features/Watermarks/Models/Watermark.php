<?php

namespace App\Features\Watermarks\Models;

use App\Features\Watermarks\Enums\WatermarkTypeEnum;
use App\Features\Watermarks\Models\Traits\WatermarkRelationTrait;
use App\Http\Helpers\TemporaryAssetUrlHelper;
use App\Http\Traits\Models\BaseModel;
use Carbon\Carbon;
use Database\Factories\WatermarkFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Scout\Searchable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Watermark extends BaseModel
{
    use HasSlug,
        WatermarkRelationTrait,
        Searchable,
        HasUuids;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'font_size' => 'integer',
        'opacity' => 'float',
        'rotate' => 'integer',
        'is_default' => 'boolean',
    ];

    protected $appends = [
        'image_url'
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'value' => $this->value,
        ];
    }

    protected static function newFactory()
    {
        return WatermarkFactory::new();
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('value')
            ->saveSlugsTo('code')
            ->skipGenerateWhen(fn () => $this->value === null);;
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->type === WatermarkTypeEnum::Text->value) 
            return null;

        $key = "watermark_{$this->id}_image_url";
        $s3Expiration = Carbon::now()->addHours(config('cache-durations.s3_temporary_url_hours', 8));
        $cacheExpiration = Carbon::now()->addHours(config('cache-durations.resource_cache_hours', 6));
        $disk = config('shakewell-parser.s3');

        return TemporaryAssetUrlHelper::get($key, $s3Expiration, $disk, $this->image_path, $cacheExpiration);
    }
}
