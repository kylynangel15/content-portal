<?php

namespace App\Features\Publications\Services\Traits;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Models\Publication;
use App\Helpers\SyncModelsHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

trait HandlesPublicationTrait
{
    /** 
     * Currently, the sorting only works for the table's columns. These are columns from other 
     * tables that should be able to sort on the datatable by design
     */
    private const CUSTOM_SORT_COLUMNS = [
        'revision', 
        'applicable_config_no', 
    ];

    /** 
     * handles updating publication (publication_no) and revision (revision) identifiers before calling PublicationVersionHandlerAction
     * for new version and update current version api endpoints
     * */
    public function updatePublicationIdentifiers(
        Publication $publication, 
        string $newPublicationNumber, 
        bool $shouldUpdatCurrentVersion = false,
        ?string $newRevision = null
    ): Publication {
        if ($publication->publication_no !== $newPublicationNumber) {
            $publication->update(['publication_no' => $newPublicationNumber]);
        }

        $currentVersion = $publication->currentVersion;

        if ($shouldUpdatCurrentVersion && $currentVersion) {
            $versionMeta = $currentVersion->version_meta;
            $versionMeta['revision'] = $newRevision;
            $currentVersion->update(['version_meta' => $versionMeta]);
        }

        return $publication->refresh();
    }

    public function applySortingAndPagination(Builder $query, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);
        $sortBy = (string) ($parameters['sort_by'] ?? 'id');
        $sortDirection = (string) ($parameters['sort_order'] ?? 'asc');

        $query->leftJoin('versions as cv', function ($join) {
            $join->on('cv.publication_id', '=', 'publications.id')
                ->where('cv.is_current', true);
        });

        $query->leftJoin('doc_types', 'publications.doc_type_id', '=', 'doc_types.id');

        if (in_array($sortBy, self::CUSTOM_SORT_COLUMNS)) {
            // Use Laravel's JSON methods when possible
            if (DB::connection()->getDriverName() === 'mysql') {
                $query->orderBy(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(cv.version_meta, '$.\"$sortBy\"'))"), $sortDirection);
            } else {
                // PostgreSQL syntax
                $query->orderBy(DB::raw("cv.version_meta->>'$sortBy'"), $sortDirection);
            }

            $query->select('publications.*');
        } else {
            match ($sortBy) {
                'issue_at' => $query->orderBy('cv.issue_at', $sortDirection),
                'release_date' => $query->orderBy('cv.release_date', $sortDirection),
                'document_type' => $query->orderBy('doc_types.title', $sortDirection),
                default => $query->orderBy('publications.' . $sortBy, $sortDirection),
            };
        }

        return $query->paginate($perPage, ['*'], 'page', $currentPage);
    }

    private function handlePublicationRelations(Publication $publication, array $payload, bool $isUpdating = false): void
    {
        if (array_key_exists('associated_publication_ids', $payload)) {
            SyncModelsHelper::toggle($publication, 'associatedPublications', $payload['associated_publication_ids']);
        }

        if (array_key_exists('collection_ids', $payload)) {
            SyncModelsHelper::toggle($publication, 'collections', $payload['collection_ids']);
        }

        $this->handleApplyWatermark($publication, $payload, $isUpdating);
    }

    private function handleApplyWatermark(Publication $publication, array $payload, bool $isUpdating): void
    {
        /** 
         * NOTE: 
         * frontend is now calling the watermark store API endpoint to create the publication's 
         * watermark and just passing the id
         */
        $isWatermarkChanged = false;
        $watermarks = [];

        if (isset($payload['watermark_id'])) {
            $watermarks = [$payload['watermark_id']];
            $isWatermarkChanged = !$publication->watermarks()->where('watermark_id', $payload['watermark_id'])->exists();
        }

        SyncModelsHelper::toggle($publication, 'watermarks', $watermarks);

        // Only clear cache if there are watermark changes
        if ($isUpdating && $isWatermarkChanged) {
            CacheHelper::flushModelsCache(collect([$publication]), 'publication-rendition-pages', 'resource');
        }
    }
}
