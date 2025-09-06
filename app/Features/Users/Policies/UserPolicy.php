<?php

namespace App\Features\Users\Policies;

use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Support\Facades\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UserPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersCreate->value);
    }

    /**
     * Determine whether the user can bulk import models.
     */
    public function bulkImport(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersBulkImport->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->can(PermissionsEnum::SettingsUsersDelete->value);
    }
}
