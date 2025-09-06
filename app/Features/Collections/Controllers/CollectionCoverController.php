<?php

namespace App\Features\Collections\Controllers;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Requests\CollectionCovers\CollectionCoverToggleRequest;
use App\Features\Collections\Requests\CollectionCovers\CollectionCoverSyncRequest;
use App\Features\Collections\Requests\CollectionPublications\CollectionPublicationIndexRequest;
use App\Features\Collections\Services\Interfaces\CollectionCoverServiceInterface;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Resources\PublicationResource;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CollectionCoverController extends BaseController
{
    public function __construct(
        private readonly CollectionCoverServiceInterface $collectionCoverService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CollectionPublicationIndexRequest $request, Collection $collection)
    {
        $publications = $this->collectionCoverService->index($collection, $request->validated());

        return ResponseHelper::success(PublicationResource::collection($publications));
    }

    public function sync(
        CollectionCoverSyncRequest $request, 
        Collection $collection, 
    ) {
        $this->collectionCoverService->sync($collection, $request->validated());

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }

    public function toggle(
        CollectionCoverToggleRequest $request, 
        Collection $collection, 
        Publication $publication,
        string $action,
    ) {
        $validated = $request->validated();
        $validated['publication_ids'] = [$publication->id];

        $this->collectionCoverService->sync($collection, $validated, $action);

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
