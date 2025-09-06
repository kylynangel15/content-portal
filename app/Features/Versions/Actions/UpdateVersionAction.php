<?php

namespace App\Features\Versions\Actions;

use App\Features\Versions\Models\Version;

class UpdateVersionAction 
{
    public function execute(Version $version, array $payload)
    {
        $version->fill($payload);
        $version->save();
        $version->refresh();
        return $version;
    }
 
}