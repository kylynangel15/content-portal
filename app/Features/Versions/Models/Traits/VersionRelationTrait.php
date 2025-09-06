<?php

namespace App\Features\Versions\Models\Traits;

use App\Features\Publications\Models\Publication;
use App\Features\Renditions\Models\Rendition;

trait VersionRelationTrait
{
    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }

    public function renditions()
    {
        return $this->hasMany(Rendition::class);
    }

    public function latestRendition()
    {
        return $this->hasOne(Rendition::class)->latestOfMany();
    }

    public function currentRendition()
    {
        return $this->hasOne(Rendition::class)
            ->where('is_current', true);
    }
}
