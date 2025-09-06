<?php

namespace App\Features\Users\Models\Traits;

use App\Features\AccessRequests\Models\AccessRequest;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Models\CollectionUser;
use App\Features\Departments\Models\Department;
use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Models\OrganizationUser;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait UserRelationTrait
{
    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class, 'collections_users')
            ->using(CollectionUser::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** 
     * TODO: 
     * add organization_id column on the users table as user belongs to only one organization
     * Reference: https://app.clickup.com/t/86cyyyb7k?comment=90160112050390&threadedComment=90160112883785
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organizations_users')
            ->using(OrganizationUser::class)
            ->withPivot('is_admin')
            ->withTimestamps();
    }

    public function accessRequest(): HasOne
    {
        return $this->hasOne(AccessRequest::class);
    }
}
