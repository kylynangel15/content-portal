<?php

namespace App\Features\Publications\Models;

use App\Http\Traits\Models\BasePivot;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PublicationRole extends BasePivot
{
    protected $table = 'publications_roles';
}
