<?php

namespace App\Features\Organizations\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OrganizationRole extends BasePivot
{
    protected $table = 'organizations_roles';
}
