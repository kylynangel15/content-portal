<?php

namespace App\Features\AccessRequests\Models;

use App\Features\AccessRequests\Models\Traits\AccessRequestRelationTrait;
use App\Http\Traits\Models\BaseModel;
use App\Http\Traits\Models\ModelFillableTrait;
use Illuminate\Database\Eloquent\Model;

class AccessRequest extends BaseModel
{
    use AccessRequestRelationTrait;

    protected $table = 'access_requests';
}
