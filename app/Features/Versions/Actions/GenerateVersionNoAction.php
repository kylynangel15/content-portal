<?php

namespace App\Features\Versions\Actions;

use App\Features\Versions\Models\Version;

class GenerateVersionNoAction 
{
    public function execute($publication)
    {
        $versionMax = $publication->versions()->where('is_parsed', true)->max('version_no');
        return ++$versionMax;
    }
 
}