<?php

namespace App\Features\Publications\Policies;

use App\Features\Publications\Models\Publication;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use App\Policies\BasePolicy;
use Illuminate\Auth\Access\Response;

class PublicationPolicy extends BasePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDocumentsView->value) ||
            $user->can(PermissionsEnum::DocumentViewerView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Publication $publication): bool
    {
        return $user->can(PermissionsEnum::SettingsDocumentsView->value) ||
            $user->can(PermissionsEnum::DocumentViewerView->value);
    }

    /**
     * Determine whether the user can search the model.
     */
    public function search(User $user): bool
    {
        return $user->can(PermissionsEnum::SearchPerform->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::SettingsDocumentsCreate->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Publication $publication): bool
    {
        return $user->can(PermissionsEnum::SettingsDocumentsEdit->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Publication $publication): bool
    {
        return $user->can(PermissionsEnum::SettingsDocumentsDelete->value);
    }

    /**
     * Determine whether the user can share the model.
     */
    public function share(User $user, Publication $publication): bool
    {
        return $user->can(PermissionsEnum::DocumentViewerShare->value);
    }

    /**
     * Determine whether the user can download the model.
     */
    public function download(User $user, Publication $publication): bool
    {
        return $user->can(PermissionsEnum::DocumentViewerDownload->value);
    }
}
