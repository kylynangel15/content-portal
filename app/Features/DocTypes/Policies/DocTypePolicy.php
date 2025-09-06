<?php

namespace App\Features\DocTypes\Policies;

use App\Features\DocTypes\Models\DocType;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;

class DocTypePolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDocTypesView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DocType $docType): bool
    {
        return $user->can(PermissionsEnum::SettingsDocTypesView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDocTypesCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DocType $docType): bool
    {
        return $user->can(PermissionsEnum::SettingsDocTypesEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DocType $docType): bool
    {
        return $user->can(PermissionsEnum::SettingsDocTypesDelete->value);
    }
}
