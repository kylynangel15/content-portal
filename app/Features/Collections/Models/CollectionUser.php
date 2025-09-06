<?php

namespace App\Features\Collections\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CollectionUser extends BasePivot
{
    protected $table = 'collections_users';
}
