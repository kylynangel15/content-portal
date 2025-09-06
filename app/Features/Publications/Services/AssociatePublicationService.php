<?php

namespace App\Features\Publications\Services;

use App\Constants\SyncActions;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\Interfaces\AssociatePublicationServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AssociatePublicationService implements AssociatePublicationServiceInterface
{
    public function index(Publication $publication, array $parameters)
    {
        $query = Publication::whereRelation('publicationsAssociatedWith', 'publication_id', $publication->id);

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function sync(
        Publication $publication, 
        string $action = 'sync',
        array $parameters,
    ) {
        $validActions = SyncActions::VALID_ACTIONS;

        if (! in_array($action, $validActions)) {
            throw new HttpException(
                Response::HTTP_BAD_REQUEST, 
                __('exceptions.invalid-sync-action', ['action' => $action, 'actions' => implode(', ', $validActions)])
            );
        }

        $publicationIds = $parameters['publication_ids'];

        if (in_array($publication->id, $publicationIds)) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, __('exceptions.associated-publications.self-association'));
        }

        // prevent duplicates
        if ($action === 'attach') $action = 'syncWithoutDetaching';

        $publication->associatedPublications()->{$action}($publicationIds);

        return $publication;
    }
}