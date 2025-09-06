<?php

namespace App\Features\Publications\Controllers;

use App\Features\Publications\Models\Publication;
use App\Features\Publications\Requests\AssociatedPublications\AssociatePublicationIndexRequest;
use App\Features\Publications\Requests\AssociatedPublications\AssociatePublicationToggleRequest;
use App\Features\Publications\Resources\PublicationResource;
use App\Features\Publications\Services\Interfaces\AssociatePublicationServiceInterface;
use App\Http\Helpers\ResponseHelper;
use App\Models\AssociatePublication;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AssociatePublicationController extends BaseController
{
    public function __construct(
        private readonly AssociatePublicationServiceInterface $associatePublicationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(AssociatePublicationIndexRequest $request, Publication $publication)
    {
        $publications = $this->associatePublicationService->index($publication, $request->validated());

        return ResponseHelper::success(PublicationResource::collection($publications));
    }

    public function handle(
        AssociatePublicationToggleRequest $request, 
        Publication $publication, 
        string $action,
    ) {
        $this->associatePublicationService->sync($publication, $action, $request->validated());

        return ResponseHelper::success([], __('publications.success'), Response::HTTP_CREATED);
    }
}
