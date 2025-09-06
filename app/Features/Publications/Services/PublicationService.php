<?php

namespace App\Features\Publications\Services;

use App\Features\Publications\Actions\CreatePublicationAction;
use App\Features\Publications\Actions\PublicationVersionHandlerAction;
use App\Features\Publications\Actions\UpdatePublicationAction;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Events\PublicationCreatedEvent;
use App\Features\Publications\Events\PublicationUpdatedEvent;
use App\Features\Publications\Helpers\FilterPublicationsHelper;
use App\Features\Publications\Mail\ShareDocumentMail;
use App\Features\Publications\Services\Interfaces\PublicationServiceInterface;
use App\Features\Publications\Services\PublicationAccessService;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\Traits\HandlesPublicationTrait;
use App\Features\Watermarks\Services\Interfaces\WatermarkServiceInterface;
use App\Http\Helpers\ResponseHelper;
use App\Http\Helpers\SearchModelHelper;
use App\Logger\SpatieLogger;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PublicationService implements PublicationServiceInterface
{
    use HandlesPublicationTrait;

    public function __construct(
        private PublicationAccessService $publicationAccessService,
        private WatermarkServiceInterface $watermarkService,
    ) {}

    public function index(array $parameters)
    {
        $query = Publication::query()
            ->select(
                'publications.id', 
                'publications.publication_no', 
                'publications.title', 
                'publications.description', 
                'publications.type', 
                'publications.status', 
                'publications.link', 
                'publications.doc_type_id'
            )
            ->with('currentVersion')
            ->withCount(['associatedPublications', 'collections']);

        // Filter publications based on user access
        $this->publicationAccessService->filterPublicationsByUserAccess($query);

        [$query, $parameters] = FilterPublicationsHelper::filter($query, $parameters);
        $query = SearchModelHelper::getResults($query, $parameters, false);

        if (isset($parameters['title'])) {
            $query->orWhere('publications.title', 'LIKE', "%{$parameters['title']}%");
        }

        if (isset($parameters['publication_number'])) {
            $query->orWhere('publications.publication_no', 'LIKE', "%{$parameters['publication_number']}%");
        }

        return $this->applySortingAndPagination($query, $parameters);
    }

    public function store(array $payload): Publication
    {
        $publication = (new PublicationVersionHandlerAction)
            ->execute($payload);

        $this->handlePublicationRelations($publication->refresh(), $payload);

        event(new PublicationCreatedEvent($publication));

        return $publication;
    }

    public function storeDraft(array $payload): Publication
    {
        $publication = (new CreatePublicationAction)->execute($payload);
        $publication->refresh();

        $version = (new PublicationVersionHandlerAction)->createVersion($publication, $payload, 1);

        $this->handlePublicationRelations($publication, $payload);

        event(new PublicationCreatedEvent($publication));

        return $publication;
    }

    public function update(array $payload, Publication $publication): Publication
    {
        $publication = (new PublicationVersionHandlerAction)
            ->execute($payload);

        $this->handlePublicationRelations($publication, $payload, true);

        event(new PublicationUpdatedEvent($publication));

        return $publication->refresh();
    }

    public function setStatus(string $status, Publication $publication): Publication
    {
        $publicationStatuses = PublicationStatusEnum::values();

        if (! in_array($status, $publicationStatuses)) {
            throw new HttpException(
                Response::HTTP_BAD_REQUEST, 
                __('exceptions.invalid-publication-status', ['status' => $status, 'statuses' => implode(', ', $publicationStatuses)])
            );
        }

        $publication->update(['status' => $status]);

        event(new PublicationUpdatedEvent($publication->refresh()));

        return $publication->refresh();
    }

    public function share(Publication $publication, array $payload): void
    {
        try {
            Mail::to($payload['emails'])->queue(new ShareDocumentMail(
                $publication,
                $payload['subject'],
                $payload['message'],
            ));

            SpatieLogger::log(
                $publication,
                'publications.shared',
                'a publication has been shared',
                $payload
            );
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function download(Publication $publication)
    {
        $currentVersion = $publication->currentVersion;

        if (! $currentVersion) {
            return ResponseHelper::error(__('exceptions.publications.versions.no-current-version'), status: Response::HTTP_NOT_FOUND);
        }

        $latestRendition = $currentVersion->latestRendition;
        $package = $latestRendition?->package;

        if (! $latestRendition || ! $package || empty($package->file_path)) {
            return ResponseHelper::error(__('exceptions.publications.download.no-latest-rendition-or-package'), status: Response::HTTP_NOT_FOUND);
        }

        SpatieLogger::log(
            $publication,
            'publications.downloaded',
            'a publication has been downloaded',
        );

        return ResponseHelper::success(['download_link' => $package->file_temporary_url]);
    }
}
