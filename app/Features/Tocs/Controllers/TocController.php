<?php

namespace App\Features\Tocs\Controllers;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Tocs\Requests\TocIndexRequest;
use App\Features\Tocs\Requests\TocStoreRequest;
use App\Features\Tocs\Requests\TocUpdateRequest;
use App\Features\Tocs\Resources\TocResource;
use App\Features\Organizations\Controllers\BaseController;
use App\Features\Publications\Models\Publication;
use App\Features\Renditions\Models\Rendition;
use App\Features\Tocs\Models\Toc;
use App\Features\Tocs\Services\Interfaces\TocServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class TocController extends BaseController
{
    public function __construct(
        private readonly TocServiceInterface $tocService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(TocIndexRequest $request, Publication $publication)
    {
        $requestKey = CacheHelper::generateKey($request->validated());
        $cacheKey = "toc-index:{$publication->id}:{$requestKey}";
        $indexKey = "toc-index:{$publication->id}";

        $internalCacheHours = config('cache-durations.internal_cache_hours', 8);

        $tocs = Cache::remember($cacheKey, now()->addHours($internalCacheHours), function () use ($request, $publication, $indexKey, $cacheKey, $internalCacheHours) {
            $data = $this->tocService->index($publication, $request->validated());
            CacheHelper::saveRequestCache($indexKey, $cacheKey, $internalCacheHours);
            return $data;
        });

        return ResponseHelper::success(TocResource::collection($tocs));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TocStoreRequest $request, Publication $publication)
    {
        $toc = $this->tocService->store($request->validated());
        return ResponseHelper::success(TocResource::make($toc), __('tocs.created'), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Publication $publication, Toc $toc)
    {
        $toc->load(['parent', 'children']);
        return ResponseHelper::success(TocResource::make($toc));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TocUpdateRequest $request, Publication $publication, Toc $toc)
    {
        $this->tocService->update($request->validated(), $toc);

        return ResponseHelper::success(TocResource::make($toc));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication, Toc $toc)
    {
        $toc->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
