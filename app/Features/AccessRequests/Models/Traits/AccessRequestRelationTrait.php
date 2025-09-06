<?php

namespace App\Features\AccessRequests\Models\Traits;

use App\Features\Organizations\Models\Organization;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait AccessRequestRelationTrait
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function approvedOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'approved_organization_id');
    }
}