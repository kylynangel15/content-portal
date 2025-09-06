<?php

namespace App\Http\Traits\Models;

use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait UserAccessFilterTrait
{
    /**
     * Apply user access filtering to a query based on user roles and permissions
     * 
     * @param Builder $query
     * @param User|null $user
     * @return void
     */
    protected function applyUserAccessFilter(Builder $query, ?User $user = null): void
    {
        if (! $user) {
            $user = Auth::user();
        }

        // If no user is authenticated, restrict access completely
        if (! $user) {
            $query->whereRaw('1 = 0'); // This will return no results
            return;
        }

        // Intelsat Admins can see all records
        if ($user->isAnIntelsatAdmin()) {
            return;
        }

        /** we are assigning the organization id to the request header on OrganizationHeaderMiddleware */
        $organizationId = Request::header('X-Header-Organization');

        if (! $organizationId) {
            $query->whereRaw('1 = 0'); // This will return no results
            return;
        }

        /**
         * NOTE: For MVP, we will only allow the 3 default roles (see RolesEnum), 
         * so we will not implement role based access for publications (applyRoleBasedFilter)
         */

        // // Organization Admins can see records within their organization
        // if ($organizationId && $user->isAdminInOrganization($organizationId)) {
        //     $this->applyOrganizationFilter($query, $organizationId);
        //     return;
        // }

        // // Apply role-based filtering for regular users
        // $this->applyRoleBasedFilter($query, $user);

        /**
         * For MVP, users and admins within an organization can see all publications 
         * under the collections assigned for their organization
         */
        $this->applyOrganizationFilter($query, $organizationId);
    }

    /**
     * Apply role-based filtering for regular users
     * This method should be implemented by classes using this trait
     * 
     * @param Builder $query
     * @param User $user
     * @return void
     */
    abstract protected function applyRoleBasedFilter(Builder $query, User $user): void;

    /**
     * Apply organization-based filtering for organization admins
     * This method should be implemented by classes using this trait
     * 
     * @param Builder $query
     * @param string $organizationId
     * @return void
     */
    abstract protected function applyOrganizationFilter(Builder $query, string $organizationId): void;

    /**
     * Scope for filtering records based on user access
     * 
     * @param Builder $query
     * @param User|null $user
     * @return Builder
     */
    public function scopeForUser(Builder $query, ?User $user = null): Builder
    {
        $this->applyUserAccessFilter($query, $user);

        return $query;
    }
}
