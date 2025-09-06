<?php

namespace App\Features\Collections\Observers;

use App\Features\Collections\Models\Collection;

class CollectionObserver
{
    /**
     * Handle the Collection "deleting" event.
     */
    public function deleting(Collection $collection): void
    {
        $collection->favorites()->delete();
    }
}
