<?php

namespace App\Features\Publications\Observers;

use App\Features\Publications\Models\Publication;

class PublicationObserver
{
    /**
     * Handle the Publication "updating" event.
     */
    public function updating(Publication $publication): void
    {
        $publication->type = $publication->getOriginal('type');
    }

    /**
     * Handle the Publication "deleting" event.
     */
    public function deleting(Publication $publication): void
    {
        $publication->favorites()->delete();
    }
}
