<?php

namespace App\Features\Renditions\Models\Traits;

use App\Features\Packages\Models\Package;
use App\Features\Renditions\Models\RenditionAsset;
use App\Features\Renditions\Models\RenditionPage;
use App\Features\Tocs\Models\Toc;
use App\Features\Versions\Models\Version;

trait RenditionRelationTrait
{

    public function package()
    {
        return $this->belongsTo( Package::class);
    }

    public function version()
    {
        return $this->belongsTo(Version::class);
    }

    public function renditionPages()
    {
        return $this->hasMany(RenditionPage::class);
    }


    public function tocs()
    {
        return $this->hasMany(Toc::class);
    }

    public function renditionAssets()
    {
        return $this->hasMany(RenditionAsset::class);
    }
}
