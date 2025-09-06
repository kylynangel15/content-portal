<?php

namespace App\Features\Collections\Models\Traits;

use App\Features\Collections\Models\CollectionCover;
use App\Features\Collections\Models\CollectionOrganization;
use App\Features\Collections\Models\CollectionPublication;
use App\Features\Collections\Models\CollectionRole;
use App\Features\Collections\Models\CollectionUser;
use App\Features\Favorites\Models\Favorite;
use App\Features\Organizations\Models\Organization;
use App\Features\Publications\Models\Publication;
use App\Features\Roles\Models\Role;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait CollectionRelationTrait
{
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'collections_users')
            ->using(CollectionUser::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'collections_publications')
            ->using(CollectionPublication::class);
    }

    public function covers(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'collections_covers')
        ->using(CollectionCover::class);
    }

    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'collections_roles')
            ->using(CollectionRole::class)
            ->withTimestamps();
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'collections_organizations')
            ->using(CollectionOrganization::class)
            ->withTimestamps();
    }
}
