<?php

namespace App\Features\Collections\Services;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\Interfaces\CollectionCoverServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionPublicationServiceInterface;
use App\Features\Collections\Services\Interfaces\CollectionServiceInterface;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Helpers\DateRangeFilterHelper;
use App\Helpers\SyncModelsHelper;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class CollectionService implements CollectionServiceInterface
{
    public function __construct(
        private readonly CollectionPublicationServiceInterface $collectionPublicationService,
        private readonly CollectionCoverServiceInterface $collectionCoverService,
    ) {
    }

    public function index(array $parameters)
    {
        $query = Collection::forUser()
                    ->select('collections.id', 'collections.title', 'collections.status', 'collections.description', 'collections.updated_at')
                    ->with(['publications' => function ($query) {
                        $query->select('publications.id', 'publications.publication_no', 'publications.title', 'publications.description', 'publications.type', 'publications.status', 'publications.doc_type_id')
                                ->whereIn('publications.status', [
                                    PublicationStatusEnum::Draft->value,
                                    PublicationStatusEnum::Published->value
                                ]);
                    }])
                    ->withCount(['covers', 'publications', 'roles']);

        $query = DateRangeFilterHelper::filter($query, $parameters, 'updated_at');

        if (isset($parameters['sort_by']) && $parameters['sort_by'] === 'roles') {
            $parameters['sort_by'] = 'roles_count';
        }

        if (Arr::has($parameters, 'filters.roles')) {
            $roles = explode(',', $parameters['filters']['roles']);

            $query->whereHas('roles', function ($query) use ($roles) {
                $query->whereIn('name', $roles);
            })->get();

            unset($parameters['filters']['roles']);
        }

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function store(array $payload): Collection
    {
        $payload['created_by'] ??= Auth::id();

        $collection = Collection::create($payload);

        if (array_key_exists('publication_ids', $payload)) {
            SyncModelsHelper::toggle($collection, 'publications', $payload['publication_ids']);
        }

        if (array_key_exists('cover_ids', $payload)) {
            $this->collectionCoverService->sync(
                $collection, 
                ['publication_ids' => $payload['cover_ids']]
            );
        }

        // if (array_key_exists('role_ids', $payload)) {
        //     SyncModelsHelper::toggle($collection, 'roles', $payload['role_ids']);
        // }

        if (array_key_exists('organization_ids', $payload)) {
            SyncModelsHelper::toggle($collection, 'organizations', $payload['organization_ids']);
        }

        return $collection;
    }

    public function update(array $payload, Collection $collection): Collection
    {
        $collection->update($payload);

        if (array_key_exists('publication_ids', $payload)) {
            SyncModelsHelper::toggle($collection, 'publications', $payload['publication_ids']);
        }

        if (array_key_exists('cover_ids', $payload)) {
            $this->collectionCoverService->sync(
                $collection->refresh(), 
                ['publication_ids' => $payload['cover_ids']]
            );
        }

        // if (array_key_exists('role_ids', $payload)) {;
        //     SyncModelsHelper::toggle($collection->refresh(), 'roles', $payload['role_ids']);
        // }

        if (array_key_exists('organization_ids', $payload)) {
            SyncModelsHelper::toggle($collection->refresh(), 'organizations', $payload['organization_ids']);
        }

        return $collection->refresh();
    }
}
