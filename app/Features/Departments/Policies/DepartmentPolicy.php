<?php

namespace App\Features\Departments\Policies;

use App\Features\Departments\Models\Department;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;

class DepartmentPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDepartmentsView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Department $department): bool
    {
        return $user->can(PermissionsEnum::SettingsDepartmentsView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDepartmentsCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Department $department): bool
    {
        return $user->can(PermissionsEnum::SettingsDepartmentsEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Department $department): bool
    {
        return $user->can(PermissionsEnum::SettingsDepartmentsDelete->value);
    }
}
