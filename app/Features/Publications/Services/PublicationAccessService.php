<?php

namespace App\Features\Publications\Services;

use App\Features\Users\Models\User;
use App\Http\Traits\Models\UserAccessFilterTrait;
use Illuminate\Database\Eloquent\Builder;

class PublicationAccessService
{
    use UserAccessFilterTrait;

    /**
     * Filter publications based on user access
     * Publications are accessible if they belong to collections where the user has a role
     * 
     * @param Builder $query
     * @param User|null $user
     * @return void
     */
    public function filterPublicationsByUserAccess(Builder $query, ?User $user = null): void
    {
        $this->applyUserAccessFilter($query, $user);
    }

    /**
     * Apply role-based filtering for publications
     * 
     * @param Builder $query
     * @param User $user
     * @return void
     */
    protected function applyRoleBasedFilter(Builder $query, User $user): void
    {
        // Get the roles that the user has
        $userRoleIds = $user->roles->pluck('id')->toArray();

        // Filter publications to only include those in collections where the user has a role
        $query->whereHas('collections', function ($collectionQuery) use ($userRoleIds) {
            $collectionQuery->whereHas('roles', function ($roleQuery) use ($userRoleIds) {
                $roleQuery->whereIn('roles.id', $userRoleIds);
            });
        });
    }

    /**
     * Apply organization-based filtering for publications
     * Organization admins can see all publications within collections of their organization
     * 
     * @param Builder $query
     * @param string $organizationId
     * @return void
     */
    protected function applyOrganizationFilter(Builder $query, string $organizationId): void
    {
        // Filter publications that belong to collections within the specified organization
        $query->whereHas('collections', function ($collectionQuery) use ($organizationId) {
            $collectionQuery->whereHas('organizations', function ($orgQuery) use ($organizationId) {
                $orgQuery->where('organizations.id', $organizationId);
            });
        });
    }
}
