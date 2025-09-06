<?php

namespace App\Features\Organizations\Models;

use App\Features\Organizations\Models\Traits\OrganizationRelationTrait;
use App\Http\Traits\Models\BaseModel;
use Database\Factories\OrganizationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Organization extends BaseModel
{
    use HasUuids,
        HasSlug,
        Searchable,
        OrganizationRelationTrait;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
        ];
    }

    protected static function newFactory()
    {
        return OrganizationFactory::new();
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
}
