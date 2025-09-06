<?php

namespace App\Features\Renditions\Models;

use App\Features\Renditions\Models\Traits\RenditionRelationTrait;
use App\Http\Traits\Models\BaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Rendition extends BaseModel
{
    use HasUuids,
        RenditionRelationTrait;

}
