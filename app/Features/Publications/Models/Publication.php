<?php

namespace App\Features\Publications\Models;

use App\Features\Publications\Helpers\GenerateTemporaryCoverPhotoLink;
use App\Features\Publications\Models\Traits\PublicationRelationTrait;
use App\Features\Publications\Observers\PublicationObserver;
use App\Features\Publications\Observers\PublicationSearchCacheObserver;
use App\Http\Traits\Models\BaseModel;
use Database\Factories\PublicationFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Laravel\Scout\Searchable;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy([
    PublicationObserver::class,
    PublicationSearchCacheObserver::class
])]
class Publication extends BaseModel
{
    use SoftDeletes, 
        HasFactory, 
        HasSlug,
        PublicationRelationTrait,
        Searchable,
        HasUuids;

    protected $with = [
        'docType:id,title',
    ];

    protected $appends = [
        'cover_photo_url',
        'is_favorite',
        'has_supersede',
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'publication_no' => $this->publication_no,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
        ];
    }

    protected static function newFactory()
    {
        return PublicationFactory::new();
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function getCoverPhotoUrlAttribute()
    {
        return GenerateTemporaryCoverPhotoLink::generate($this);
    }

    public function getIsFavoriteAttribute(): bool
    {
        if (! Auth::check()) return false;

        return $this->favorites()->where('user_id', Auth::id())->exists();
    }

    public function getHasSupersedeAttribute(): bool
    {
        return $this->versions()->where('is_supersede', true)->exists();
    }
}
