<?php

namespace App\Features\Collections\Services;

use App\Constants\CoverLimit;
use App\Constants\SyncActions;
use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\Interfaces\CollectionCoverServiceInterface;
use App\Features\Publications\Models\Publication;
use App\Http\Helpers\SearchModelHelper;
use App\Logger\SpatieLogger;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CollectionCoverService implements CollectionCoverServiceInterface
{
    public function index(Collection $collection, array $parameters)
    {
        $query = Publication::whereRelation('coverForCollections', 'collection_id', $collection->id);

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function sync(
        Collection $collection,
        array $payload,
        string $action = 'sync',
    ) {
        $publicationIds = $payload['publication_ids'] ?? [];
        $maxCovers = CoverLimit::MAX_COVERS;

        $this->validateAction($action);
        $this->validateCoverLimit($collection, $action, $publicationIds, $maxCovers);

        $collection->covers()->{$action}($publicationIds);

        SpatieLogger::log(
            $collection,
            "collections.{$action}-covers",
            "covers has been {$action} to a collection",
            $payload
        );

        return $collection;
    }

    private function validateAction(string $action): void
    {
        if (!in_array($action, SyncActions::VALID_ACTIONS, true)) {
            throw new HttpException(
                Response::HTTP_BAD_REQUEST,
                __('exceptions.invalid-sync-action', [
                    'action' => $action,
                    'actions' => implode(', ', SyncActions::VALID_ACTIONS)
                ])
            );
        }
    }

    private function validateCoverLimit(
        Collection $collection,
        string $action,
        array $publicationIds,
        int $maxCovers
    ): void
    {
        if ($action === 'sync' && count($publicationIds) > $maxCovers) {
            throw new HttpException(
                Response::HTTP_UNPROCESSABLE_ENTITY,
                __('exceptions.collection-covers.limit-reached')
            );
        }

        if (
            $action === 'attach' && 
            ($collection->covers()->count() + count($publicationIds)) > $maxCovers
        ) {
            throw new HttpException(
                Response::HTTP_UNPROCESSABLE_ENTITY,
                __('exceptions.collection-covers.limit-reached')
            );
        }
    }
}