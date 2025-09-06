<?php

namespace App\Features\Renditions\Policies;

use App\Features\Renditions\Models\Rendition;
use App\Features\Users\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Nova;

class RenditionPolicy
{
    /**
     * Determine whether the user can create a rendition.
     *
     * @param  \App\Features\Users\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return Nova::whenServing(function (NovaRequest $request) {
            return false;
        });
    }

    /**
     * Determine whether the user can update the rendition.
     *
     * @param  \App\Features\Users\Models\User  $user
     * @param  \App\Features\Renditions\Models\Rendition  $rendition
     * @return bool
     */
    public function update(User $user, Rendition $rendition): bool
    {
        return Nova::whenServing(function (NovaRequest $request) {
            return false;
        });
    }

    /**
     * Determine whether the user can delete the rendition.
     *
     * @param  \App\Features\Users\Models\User  $user
     * @param  \App\Features\Renditions\Models\Rendition  $rendition
     * @return bool
     */
    public function delete(User $user, Rendition $rendition): bool
    {
        return Nova::whenServing(function (NovaRequest $request) {
            return false;
        });
    }
}
