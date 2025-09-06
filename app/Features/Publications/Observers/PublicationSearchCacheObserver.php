<?php

namespace App\Features\Publications\Observers;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Models\Publication;
use Illuminate\Support\Facades\Cache;

class PublicationSearchCacheObserver
{
    /**
     * Handle the Publication "created" event.
     */
    public function created(Publication $publication): void
    {
        $this->clearSearchCache();
    }

    /**
     * Handle the Publication "updated" event.
     */
    public function updated(Publication $publication): void
    {
        $this->clearSearchCache();
    }

    /**
     * Handle the Publication "deleted" event.
     */
    public function deleted(Publication $publication): void
    {
        $this->clearSearchCache();
    }

    /**
     * Handle the Publication "restored" event.
     */
    public function restored(Publication $publication): void
    {
        $this->clearSearchCache();
    }

    /**
     * Handle the Publication "force deleted" event.
     */
    public function forceDeleted(Publication $publication): void
    {
        $this->clearSearchCache();
    }

    /**
     * Clear all publication search caches
     */
    private function clearSearchCache(): void
    {
        $this->clearCacheByKey('publication_search_keys');
        $this->clearCacheByKey('publication_search_resource_keys');
        $this->clearCacheByKey('publication_search_response_keys');
    }

    /**
     * Clear cache by index key
     */
    private function clearCacheByKey(string $indexKey): void
    {
        $keys = Cache::get($indexKey, []);

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        Cache::forget($indexKey);
    }
}
