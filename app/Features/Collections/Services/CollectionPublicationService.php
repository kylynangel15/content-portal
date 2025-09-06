<?php

namespace App\Features\Collections\Services;

use App\Constants\SyncActions;
use App\Features\Publications\Models\Publication;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\Interfaces\CollectionPublicationServiceInterface;
use App\Features\Publications\Helpers\FilterPublicationsHelper;
use App\Features\Publications\Services\PublicationAccessService;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CollectionPublicationService implements CollectionPublicationServiceInterface
{
    public function __construct(
        private PublicationAccessService $publicationAccessService
    ) {}

    public function index(Collection $collection, array $parameters)
    {
        $query = Publication::whereRelation('collections', 'collection_id', $collection->id);
        [$query, $parameters] = FilterPublicationsHelper::filter($query, $parameters);

        // Filter publications based on user access
        $this->publicationAccessService->filterPublicationsByUserAccess($query);

        return SearchModelHelper::getResults($query, $parameters);
    }


    public function sync(
        Collection $collection, 
        array $payload,
        string $action = 'sync'
    ) {
        $publicationIds = $payload['publication_ids'];
        $validActions = SyncActions::VALID_ACTIONS;

        if (! in_array($action, $validActions)) {
            throw new HttpException(
                Response::HTTP_BAD_REQUEST, 
                __('exceptions.invalid-sync-action', ['action' => $action, 'actions' => implode(', ', $validActions)])
            );
        }

        $collection->publications()->{$action}($publicationIds);

        return $collection;
    }
}
