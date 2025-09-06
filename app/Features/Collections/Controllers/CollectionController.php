<?php

namespace App\Features\Collections\Controllers;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Requests\Collections\CollectionIndexRequest;
use App\Features\Collections\Requests\Collections\CollectionStoreRequest;
use App\Features\Collections\Requests\Collections\CollectionUpdateRequest;
use App\Features\Collections\Resources\CollectionResource;
use App\Features\Collections\Services\Interfaces\CollectionServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CollectionController extends BaseController
{
    public function __construct(
        private readonly CollectionServiceInterface $collectionService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CollectionIndexRequest $request)
    {
        $collections = $this->collectionService->index($request->validated());

        return ResponseHelper::success(CollectionResource::collection($collections));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CollectionStoreRequest $request)
    {
        $watermark = $this->collectionService->store($request->validated());

        return ResponseHelper::success(CollectionResource::make($watermark), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Collection $collection)
    {
        Gate::authorize('view', $collection);

        $collection->load('publications');

        return ResponseHelper::success(CollectionResource::make($collection));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CollectionUpdateRequest $request, Collection $collection)
    {
        $this->collectionService->update($request->validated(), $collection);

        return ResponseHelper::success(CollectionResource::make($collection->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collection $collection)
    {
        Gate::authorize('delete', $collection);

        $collection->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
