<?php

namespace App\Features\Collections\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CollectionPublication extends BasePivot
{
    protected $table = 'collections_publications';
}
