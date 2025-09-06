<?php

namespace App\Features\Collections\Policies;

use App\Features\Collections\Models\Collection;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Request;

class CollectionPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsView->value) ||
            $user->can(PermissionsEnum::CollectionsView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsView->value) ||
            $user->can(PermissionsEnum::CollectionsView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsDelete->value);
    }

    /**
     * Determine whether the user can assign collections to organizations.
     */
    public function assignToOrganizations(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsAssignToOrganizations->value);
    }

    /**
     * Determine whether the user can remove collections from organizations.
     */
    public function removeFromOrganization(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsRemoveFromOrganization->value);
    }

    /**
     * Determine whether the user can assign collection roles to organizations.
     */
    public function assignToOrganizationRoles(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsAssignToOrganizationRoles->value);
    }

    /**
     * Determine whether the user can remove collection roles from organizations.
     */
    public function removeFromOrganizationRole(User $user, Collection $collection): bool
    {
        return $user->can(PermissionsEnum::SettingsCollectionsRemoveFromOrganizationRole->value);
    }
}
