<?php

namespace App\Features\Publications\Controllers;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Controllers\BaseController;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Requests\Publications\PublicationDownloadRequest;
use App\Features\Publications\Requests\Publications\PublicationIndexRequest;
use App\Features\Publications\Requests\Publications\PublicationPublishRequest;
use App\Features\Publications\Requests\Publications\PublicationDraftRequest;
use App\Features\Publications\Requests\Publications\PublicationSearchRequest;
use App\Features\Publications\Requests\Publications\PublicationShareRequest;
use App\Features\Publications\Requests\Publications\PublicationStoreDraftRequest;
use App\Features\Publications\Requests\Publications\PublicationStoreRequest;
use App\Features\Publications\Requests\Publications\PublicationUpdateRequest;
use App\Features\Publications\Resources\PublicationResource;
use App\Features\Publications\Resources\PublicationSearchResource;
use App\Features\Publications\Services\Interfaces\PublicationSearchServiceInterface;
use App\Features\Publications\Services\Interfaces\PublicationServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PublicationController extends BaseController
{
    public function __construct(
        private readonly PublicationServiceInterface $publicationService,
        private readonly PublicationSearchServiceInterface $publicationSearchService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(PublicationIndexRequest $request)
    {
        $publications = $this->publicationService->index($request->validated());

        return ResponseHelper::success(PublicationResource::collection($publications));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PublicationStoreRequest $request)
    {
        $this->publicationService->store($request->validated());

        return ResponseHelper::success([], __('publications.created'), Response::HTTP_CREATED);
    }

    /**
     * Store a newly created resource as draft in storage.
     */
    public function storeDraft(PublicationStoreDraftRequest $request)
    {
        $this->publicationService->storeDraft($request->validated());

        return ResponseHelper::success([], __('publications.saved-as-draft'), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Publication $publication)
    {
        Gate::authorize('view', $publication);

        if ($publication->status === PublicationStatusEnum::Failed->value) {
            throw new HttpException(Response::HTTP_FORBIDDEN, __('exceptions.publications.parsing-failed'));
        }

        $publication->load([
            'collections',
            'currentVersion',
            'currentVersion.currentRendition' => function ($query) {
                $query->select([
                    'id',
                    'version_id',
                    'package_id',
                    'type',
                    'cover_photo_path',
                    'is_parsed',
                    'is_current',
                ]);
            },
            'currentVersion.currentRendition.package' => function ($query) {
                $query->select([
                    'id',
                    'file_type',
                    'file_name',
                    'file_path',
                    'status',
                    'location',
                    'total_pages',
                ]);
            },
            'versions',
            'associatedPublications',
            'watermarks',
        ]);

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PublicationUpdateRequest $request, Publication $publication)
    {
        $this->publicationService->update($request->validated(), $publication);

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        Gate::authorize('delete', $publication);

        $publication->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }

    public function draft(PublicationDraftRequest $request, Publication $publication)
    {
        $publication = $this->publicationService->setStatus('draft', $publication);

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    public function publish(PublicationPublishRequest $request, Publication $publication)
    {
        $publication = $this->publicationService->setStatus('published', $publication);

        return ResponseHelper::success(PublicationResource::make($publication));
    }

    public function share(PublicationShareRequest $request, Publication $publication)
    {
        $publication = $this->publicationService->share($publication, $request->validated());

        return ResponseHelper::success([], __('publications.shared'));
    }

    public function download(PublicationDownloadRequest $request, Publication $publication)
    {
        return $this->publicationService->download($publication);
    }

    /**
     * Search for publications based on various criteria
     */
    public function search(PublicationSearchRequest $request)
    {
        // Perform the search (caching is handled in the service layer)
        $results = $this->publicationSearchService->search($request->validated());

        // Return the response with resource transformation
        return ResponseHelper::success(PublicationSearchResource::collection($results));
    }
}
