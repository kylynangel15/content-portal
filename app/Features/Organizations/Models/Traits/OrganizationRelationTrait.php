<?php

namespace App\Features\Organizations\Models\Traits;

use App\Features\Organizations\Models\OrganizationRole;
use App\Features\Organizations\Models\OrganizationUser;
use App\Features\Users\Enums\UserStatus;
use App\Features\Roles\Models\Role;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait OrganizationRelationTrait
{
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organizations_users')
                    ->using(OrganizationUser::class)
                    ->withPivot('is_admin')
                    ->where('is_admin', false)
                    ->whereIn('users.status', [UserStatus::APPROVED->value]);
    }

    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'organizations_users')
                    ->withPivot('is_admin')
                    ->where('is_admin', true);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'organizations_roles')
                    ->using(OrganizationRole::class);
    }
}