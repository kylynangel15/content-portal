<?php

namespace App\Features\Packages\Models\Traits;

use App\Features\Renditions\Models\Rendition;

trait PackageRelationTrait
{
    public function rendition()
    {
        return $this->hasOne(Rendition::class);
    }
}
