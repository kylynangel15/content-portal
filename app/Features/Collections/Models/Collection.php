<?php

namespace App\Features\Collections\Models;

use App\Features\Collections\Models\Traits\CollectionRelationTrait;
use App\Features\Collections\Observers\CollectionObserver;
use App\Features\Users\Models\User;
use App\Http\Traits\Models\BaseModel;
use App\Http\Traits\Models\UserAccessFilterTrait;
use Database\Factories\CollectionFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\Auth;
use Laravel\Scout\Searchable;

#[ObservedBy([CollectionObserver::class])]
class Collection extends BaseModel
{
    use CollectionRelationTrait,
        Searchable,
        HasUuids,
        UserAccessFilterTrait;

    protected $with = [
        'creator:id,first_name,last_name,email',
        'covers:id',
        'roles:id,name',
        'organizations:id,name',
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }

    protected static function newFactory()
    {
        return CollectionFactory::new();
    }

    /**
     * Apply role-based filtering for collections
     * 
     * @param Builder $query
     * @param User $user
     * @return void
     */
    protected function applyRoleBasedFilter(Builder $query, User $user): void
    {
        // Get the roles that the user has
        $userRoleIds = $user->roles->pluck('id')->toArray();

        // Users can access collections via their roles on collections_roles
        $query->whereHas('roles', function ($roleQuery) use ($userRoleIds) {
            $roleQuery->whereIn('roles.id', $userRoleIds);
        });
    }

    /**
     * Apply organization-based filtering for collections
     * Organization admins can see all collections within their organization
     * 
     * @param Builder $query
     * @param string $organizationId
     * @return void
     */
    protected function applyOrganizationFilter(Builder $query, string $organizationId): void
    {
        // Filter collections that belong to the specified organization
        $query->whereHas('organizations', function ($orgQuery) use ($organizationId) {
            $orgQuery->where('organizations.id', $organizationId);
        });
    }

    public function getIsFavoriteAttribute(): bool
    {
        if (! Auth::check()) return false;

        return $this->favorites()->where('user_id', Auth::id())->exists();
    }
}
