<?php

namespace App\Features\DocTypes\Models;

use App\Http\Traits\Models\BaseModel;
use Database\Factories\DocTypeFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class DocType extends BaseModel
{
    use HasSlug,
        HasUuids;

    protected static function newFactory()
    {
        return DocTypeFactory::new();
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('code');
    }
}
