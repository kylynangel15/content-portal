<?php

namespace App\Features\Watermarks\Models\Traits;

use App\Features\Publications\Models\Publication;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait WatermarkRelationTrait
{
    public function publications(): MorphToMany
    {
        return $this->morphedByMany(Publication::class, 'watermarkable')
            ->withTimestamps();
    }
}
