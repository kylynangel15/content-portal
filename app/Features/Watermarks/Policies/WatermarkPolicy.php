<?php

namespace App\Features\Watermarks\Policies;

use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Features\Watermarks\Models\Watermark;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;

class WatermarkPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsWatermarksView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Watermark $watermark): bool
    {
        return $user->can(PermissionsEnum::SettingsWatermarksView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsWatermarksCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Watermark $watermark): bool
    {
        return $user->can(PermissionsEnum::SettingsWatermarksEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Watermark $watermark): bool
    {
        return $user->can(PermissionsEnum::SettingsWatermarksDelete->value);
    }
}
