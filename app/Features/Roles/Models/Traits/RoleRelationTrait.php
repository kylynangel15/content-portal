<?php

namespace App\Features\Roles\Models\Traits;

use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Models\OrganizationRole;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait RoleRelationTrait
{
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organizations_roles')
            ->using(OrganizationRole::class)
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class, 
            config('permission.table_names.model_has_roles'), 
            'role_id', 
            'model_id'
        )->where('model_type', User::class);
    }
}
