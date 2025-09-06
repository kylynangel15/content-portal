<?php

namespace App\Features\Versions\Models;

use App\Features\Versions\Models\Traits\VersionRelationTrait;
use App\Features\Versions\Observers\VersionObserver;
use App\Http\Traits\Models\BaseModel;
use Database\Factories\VersionFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy([VersionObserver::class])]
class Version extends BaseModel
{
    use HasSlug,
        VersionRelationTrait,
        HasUuids;

    protected function casts(): array
    {
        return [
            // 'version_meta' => 'array',
            'approved' => 'boolean',
            'archived' => 'boolean',
            'is_current' => 'boolean',
            'is_supersede' => 'boolean',
            'new_badge' => 'boolean',
            'is_parsed' => 'boolean',
            'scheduled_at' => 'datetime',
            'issue_at' => 'datetime',
        ];
    }

    protected static function newFactory()
    {
        return VersionFactory::new();
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    /**
     * Custom accessor since version_meta is being saved incorrectly (double encoded)
     * This should handle double and single encoded JSON strings
     */
    public function getVersionMetaAttribute()
    {
        $value = $this->attributes['version_meta'] ?? null;

        if (! $value) return null;

        $data = json_decode($value, true);

        if (is_string($data)) {
            return json_decode($data, true);
        }

        return $data;
    }
}
