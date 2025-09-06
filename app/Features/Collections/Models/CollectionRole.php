<?php

namespace App\Features\Collections\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CollectionRole extends BasePivot
{
    protected $table = 'collections_roles';
}
