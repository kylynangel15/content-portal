<?php

namespace App\Features\Publications\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AssociatePublication extends BasePivot
{
    protected $table = 'associated_publications';
}
