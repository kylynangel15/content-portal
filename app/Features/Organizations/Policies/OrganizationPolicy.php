<?php

namespace App\Features\Organizations\Policies;

use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;

class OrganizationPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsOrganizationView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Organization $organization): bool
    {
        return $user->can(PermissionsEnum::SettingsOrganizationView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsOrganizationCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Organization $organization): bool
    {
        return $user->can(PermissionsEnum::SettingsOrganizationEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Organization $organization): bool
    {
        return $user->can(PermissionsEnum::SettingsOrganizationDelete->value);
    }
}
