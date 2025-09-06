<?php

namespace App\Features\Tocs\Models\Traits;

use App\Features\Renditions\Models\Rendition;
use App\Features\Tocs\Models\Toc;

trait TocRelationTrait
{
    public function parent()
    {
        return $this->belongsTo(Toc::class, 'parent_id');
    }

    /**
     * Child TOCs
     */
    public function children()
    {
        return $this->hasMany(Toc::class, 'parent_id');
    }

    /**
     * Rendition relationship
     */
    public function rendition()
    {
        return $this->belongsTo(Rendition::class, 'rendition_id');
    }
}
