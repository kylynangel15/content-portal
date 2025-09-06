<?php

namespace App\Features\Publications\Controllers;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Requests\PublicationRenditionPages\PublicationRenditionPageIndexRequest;
use App\Features\Publications\Requests\PublicationRenditionPages\PublicationRenditionPageSearchRequest;
use App\Features\Publications\Services\Interfaces\PublicationRenditionPageServiceInterface;
use App\Features\Renditions\Helpers\PageContentHelper;
use App\Features\Renditions\Models\RenditionPage;
use App\Features\Renditions\Resources\RenditionPageIndexResource;
use App\Features\Renditions\Resources\RenditionPageSearchResource;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicationRenditionPageController extends BaseController
{
    public function __construct(
        private readonly PublicationRenditionPageServiceInterface $publicationRenditionPageService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(PublicationRenditionPageIndexRequest $request, Publication $publication)
    {
        $requestKey = CacheHelper::generateKey($request->validated());
        $cacheKey = "publication-rendition-pages:{$publication->id}:{$requestKey}";
        $indexKey = "publication-rendition-pages:{$publication->id}";
        $cacheKeyResouces = "publication-rendition-pages:{$publication->id}:{$requestKey}:resource";
        $indexKeyResources = "publication-rendition-pages:{$publication->id}:resource";

        $internalCacheHours = config('cache-durations.internal_cache_hours', 8);
        $resourceCacheHours = config('cache-durations.resource_cache_hours', 6);

        $renditionPages = Cache::remember($cacheKey, now()->addHours($internalCacheHours), function () use ($request, $publication, $indexKey, $cacheKey, $internalCacheHours) {
            $data = $this->publicationRenditionPageService->index($publication, $request->validated());
            CacheHelper::saveRequestCache($indexKey, $cacheKey, $internalCacheHours);
            return $data;
        });

        $renditionResources = Cache::remember($cacheKeyResouces, now()->addHours($resourceCacheHours), function () 
            use ($indexKey, $cacheKeyResouces, $renditionPages, $indexKeyResources, $resourceCacheHours) {
            $data = ResponseHelper::success(RenditionPageIndexResource::collection($renditionPages));
            CacheHelper::saveRequestCache($indexKey, $cacheKeyResouces, $resourceCacheHours);
            CacheHelper::saveRequestCache($indexKeyResources, $cacheKeyResouces, $resourceCacheHours);
            return $data;
        });

        return $renditionResources;
    }

    /**
     * Search through publication's rendition pages.
     * Optimized with better caching strategy and response handling
     */
    public function search(PublicationRenditionPageSearchRequest $request, Publication $publication)
    {
        $validated = $request->validated();
        $searchTerm = $validated['query'] ?? '';

        // If no search term, return empty results immediately
        if (empty($searchTerm)) {
            return ResponseHelper::success([]);
        }

        // Generate cache keys
        $requestKey = CacheHelper::generateKey($validated);
        $cacheKey = "publication-rendition-pages:search:{$publication->id}:{$requestKey}";
        $indexKey = "publication-rendition-pages:search:{$publication->id}";
        $resourceCacheKey = "publication-rendition-pages:search:{$publication->id}:{$requestKey}:resource";

        $internalCacheHours = config('cache-durations.internal_cache_hours', 8);

        // Cache the search results
        $results = Cache::remember($cacheKey, now()->addHours($internalCacheHours), function () use ($validated, $publication, $indexKey, $cacheKey, $internalCacheHours) {
            $data = $this->publicationRenditionPageService->search($publication, $validated);
            CacheHelper::saveRequestCache($indexKey, $cacheKey, $internalCacheHours);
            return $data;
        });

        // Cache the formatted response separately to avoid re-processing on each request
        $response = Cache::remember($resourceCacheKey, now()->addHours($internalCacheHours), function () use ($results, $indexKey, $resourceCacheKey, $internalCacheHours) {
            $data = ResponseHelper::success(RenditionPageSearchResource::collection($results));
            CacheHelper::saveRequestCache($indexKey, $resourceCacheKey, $internalCacheHours);
            return $data;
        });

        return $response;
    }

    /**
     * Display the specified resource.
     */
    public function preview(RenditionPage $renditionPage)
    {
        return PageContentHelper::preparePageWithWatermark($renditionPage->id);
    }

    /**
     * For Tests Only.
     * We can use this to see the plain text version of a rendition page, useful for search api endpoints.
     */
    public function extract(RenditionPage $renditionPage)
    {
        return PageContentHelper::extract($renditionPage);
    }
}
