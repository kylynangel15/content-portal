<?php

namespace App\Features\Versions\Observers;

use App\Features\Versions\Models\Version;

class VersionObserver
{
    /**
     * Handle the Version "updating" event.
     */
    public function updating(Version $version): void
    {
        $version->publication_id = $version->getOriginal('publication_id');
        $version->version_no = $version->getOriginal('version_no');
    }
}
