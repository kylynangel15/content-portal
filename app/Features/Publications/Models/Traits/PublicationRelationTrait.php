<?php

namespace App\Features\Publications\Models\Traits;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Models\CollectionCover;
use App\Features\DocTypes\Models\DocType;
use App\Features\Favorites\Models\Favorite;
use App\Features\Publications\Models\AssociatePublication;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Models\PublicationRole;
use App\Features\Roles\Models\Role;
use App\Features\Versions\Models\Version;
use App\Features\Watermarks\Models\Watermark;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait PublicationRelationTrait
{
    /** 
     * TODO: 
     * considering adding watermark_id column on the users table as a document/publication only has one watermark
     */
    public function watermarks(): MorphToMany
    {
        return $this->morphToMany(Watermark::class, 'watermarkable')
            ->withTimestamps();
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collections_publications');
    }

    public function versions()
    {
        return $this->hasMany(Version::class);
    }

    public function currentVersion()
    {
        return $this->hasOne(Version::class)
            ->where('is_current', true);
    }

    public function coverForCollections(): BelongsToMany
    {
        return $this->belongsToMany(
            Publication::class,
            'collections_covers'
        )->using(CollectionCover::class);
    }

    public function associatedPublications(): BelongsToMany
    {
        return $this->belongsToMany(
            Publication::class,
            'associated_publications',
            'publication_id',
            'associated_id'
        )->using(AssociatePublication::class);
    }

    public function publicationsAssociatedWith(): BelongsToMany
    {
        return $this->belongsToMany(
            Publication::class,
            'associated_publications',
            'associated_id',
            'publication_id'
        )->using(AssociatePublication::class);
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function docType(): BelongsTo
    {
        return $this->belongsTo(DocType::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'publications_roles')
            ->using(PublicationRole::class)
            ->withTimestamps();
    }
}