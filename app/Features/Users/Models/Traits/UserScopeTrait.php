<?php

namespace App\Features\Users\Models\Traits;

use App\Features\Roles\Enums\RolesEnum;
use Illuminate\Database\Eloquent\Builder;

trait UserScopeTrait
{
    public function scopeIntelsatAdmins(Builder $query): Builder
    {
        return $query->role(RolesEnum::IntelsatAdmin->value);
    }

    private function scopeOrganizationUsersWithPivot(
        Builder $query,
        bool $isAdmin,
        string $role,
        ?string $organizationId = null
    ): Builder {
        return $query
            ->role($role)
            ->whereHas('organizations', function ($q) use ($isAdmin, $organizationId) {
                if ($organizationId) {
                    $q->where('organizations.id', $organizationId);
                }

                $q->wherePivot('is_admin', $isAdmin);
            });
    }

    public function scopeOrganizationAdmins(Builder $query): Builder
    {
        return $query->organizationUsersWithPivot(true, RolesEnum::OrganizationAdmin->value);
    }

    public function scopeOrganizationAdminsOf(Builder $query, string $organizationId): Builder
    {
        return $query->organizationUsersWithPivot(true, RolesEnum::OrganizationAdmin->value, $organizationId);
    }

    public function scopeOrganizationUsers(Builder $query): Builder
    {
        return $query->organizationUsersWithPivot(false, RolesEnum::User->value);
    }

    public function scopeOrganizationUsersOf(Builder $query, string $organizationId): Builder
    {
        return $query->organizationUsersWithPivot(false, RolesEnum::User->value, $organizationId);
    }
}
