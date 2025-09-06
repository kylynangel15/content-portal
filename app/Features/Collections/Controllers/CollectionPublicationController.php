<?php

namespace App\Features\Collections\Controllers;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Requests\CollectionPublications\CollectionPublicationToggleRequest;
use App\Features\Collections\Requests\CollectionPublications\CollectionPublicationIndexRequest;
use App\Features\Collections\Requests\CollectionPublications\CollectionPublicationSyncRequest;
use App\Features\Collections\Services\Interfaces\CollectionPublicationServiceInterface;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Resources\PublicationResource;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CollectionPublicationController extends BaseController
{
    public function __construct(
        private readonly CollectionPublicationServiceInterface $collectionPublicationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(CollectionPublicationIndexRequest $request, Collection $collection)
    {
        $publications = $this->collectionPublicationService->index($collection, $request->validated());

        return ResponseHelper::success(PublicationResource::collection($publications));
    }

    public function sync(
        CollectionPublicationSyncRequest $request, 
        Collection $collection, 
    ) {
        $this->collectionPublicationService->sync($collection, $request->validated());

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }

    /**
     * Handle attach, detach, or syncing of collection publications.
     */
    public function toggle(
        CollectionPublicationToggleRequest $request, 
        Collection $collection, 
        Publication $publication,
        string $action,
    ) {
        $validated = $request->validated();
        $validated['publication_ids'] = [$publication->id];

        $this->collectionPublicationService->sync($collection, $validated, $action);

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
