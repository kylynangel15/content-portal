<?php

namespace App\Features\Publications\Services;

use App\Features\Caches\Helpers\CacheHelper;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Services\PublicationAccessService;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\Interfaces\PublicationSearchServiceInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicationSearchService implements PublicationSearchServiceInterface
{
    private const CACHE_DURATION = 60;
    private const DEFAULT_PER_PAGE = 10;
    private const DEFAULT_CURRENT_PAGE = 1;

    public function __construct(
        private PublicationAccessService $publicationAccessService
    ) {}

    public function search(array $parameters): LengthAwarePaginator
    {
        $searchParams = $this->extractSearchParams($parameters);
        $paginationParams = $this->extractPaginationParams($parameters);
        $searchMode = strtoupper($parameters['mode'] ?? 'AND');

        // Return all publications if no search criteria provided
        if ($this->hasNoSearchCriteria($searchParams)) {
            return $this->getAllPublications($paginationParams);
        }

        return $this->getCachedSearchResults($searchParams, $paginationParams, $searchMode);
    }

    private function extractSearchParams(array $parameters): array
    {
        return [
            'search_keyword' => $parameters['search_keyword'] ?? null,
            'title' => $parameters['publication_title'] ?? null,
            'publication_number' => $parameters['publication_number'] ?? null,
            'doc_type' => $parameters['doc_type'] ?? null,
            'release_date_range_start' => $parameters['release_date_range_start'] ?? null,
            'release_date_range_end' => $parameters['release_date_range_end'] ?? null,
            'applicable_config_no' => $parameters['applicable_config_no'] ?? null,
        ];
    }

    private function extractPaginationParams(array $parameters): array
    {
        return [
            'per_page' => $parameters['per_page'] ?? self::DEFAULT_PER_PAGE,
            'current_page' => $parameters['current_page'] ?? self::DEFAULT_CURRENT_PAGE,
            'sort_by' => $parameters['sort_by'] ?? 'publication_no',
            'sort_order' => $parameters['sort_order'] ?? 'asc',
        ];
    }

    private function hasNoSearchCriteria(array $searchParams): bool
    {
        return collect($searchParams)->filter()->isEmpty();
    }

    private function getCachedSearchResults(array $searchParams, array $paginationParams, string $searchMode): LengthAwarePaginator
    {
        $cacheKey = $this->generateCacheKey($searchParams, $paginationParams, $searchMode);

        return Cache::remember($cacheKey, now()->addMinutes(self::CACHE_DURATION), function () use ($searchParams, $paginationParams, $searchMode, $cacheKey) {
            $results = $this->performSearch($searchParams, $paginationParams, $searchMode);

            // Save cache key for invalidation
            CacheHelper::saveRequestCache('publication_search_keys', $cacheKey, 24);

            return $results;
        });
    }

    private function generateCacheKey(array $searchParams, array $paginationParams, string $searchMode): string
    {
        $cacheParams = array_merge($searchParams, $paginationParams, [
            'user_id' => Auth::id(),
            'search_mode' => $searchMode
        ]);

        return 'publication_search_' . CacheHelper::generateKey($cacheParams);
    }

    private function performSearch(array $searchParams, array $paginationParams, string $searchMode): LengthAwarePaginator
    {
        $query = $this->buildBaseQuery();
        $this->applySearchConditions($query, $searchParams, $searchMode);
        $this->addEagerLoading($query);
        $this->applySorting($query, $paginationParams);

        return $query->distinct()->paginate(
            $paginationParams['per_page'], 
            ['publications.id'], 
            'page', 
            $paginationParams['current_page']
        );
    }

    private function getAllPublications(array $paginationParams): LengthAwarePaginator
    {
        $query = $this->buildBaseQuery();
        $this->addEagerLoading($query);
        $this->applySorting($query, $paginationParams);

        return $query->paginate(
            $paginationParams['per_page'], 
            ['publications.id'], 
            'page', 
            $paginationParams['current_page']
        );
    }

    private function buildBaseQuery(): Builder
    {
        $query = Publication::query()
            ->select('publications.*')
            ->whereNot('publications.status', PublicationStatusEnum::Failed->value);

        $this->publicationAccessService->filterPublicationsByUserAccess($query);

        return $query;
    }

    private function addEagerLoading(Builder $query): void
    {
        $query->with([
            'docType:id,code,title',
            'currentVersion' => fn($q) => $q->select('id', 'publication_id', 'is_current', 'release_date', 'version_meta'),
            'currentVersion.currentRendition' => fn($q) => $q->select('id', 'version_id', 'is_current'),
            'currentVersion.currentRendition.renditionPages' => fn($q) => $q->select('id', 'rendition_id', 'page_no')
                ->where('page_no', 1)
                ->limit(1)
        ]);
    }

    private function applySearchConditions(Builder $query, array $searchParams, string $searchMode): void
    {
        if (!collect($searchParams)->filter()->isNotEmpty()) {
            return;
        }

        $searchMode === 'AND' 
            ? $this->applyAndConditions($query, $searchParams)
            : $this->applyOrConditions($query, $searchParams);
    }

    private function applyAndConditions(Builder $query, array $searchParams): void
    {
        $this->applySearchKeyword($query, $searchParams['search_keyword']);
        $this->applyTitleFilter($query, $searchParams['title']);
        $this->applyPublicationNumberFilter($query, $searchParams['publication_number']);
        $this->applyDocTypeFilter($query, $searchParams['doc_type']);
        $this->applyApplicableConfigNoFilter($query, $searchParams['applicable_config_no']);
        $this->applyReleaseDateFilter($query, $searchParams['release_date_range_start'], $searchParams['release_date_range_end']);
    }

    private function applyOrConditions(Builder $query, array $searchParams): void
    {
        $query->where(function (Builder $q) use ($searchParams) {
            $hasCondition = false;

            if ($searchParams['search_keyword']) {
                $this->applySearchKeyword($q, $searchParams['search_keyword']);
                $hasCondition = true;
            }

            $this->applyConditionalFilter($q, $searchParams['title'], 'applyTitleFilter', $hasCondition);
            if ($searchParams['title']) $hasCondition = true;

            $this->applyConditionalFilter($q, $searchParams['publication_number'], 'applyPublicationNumberFilter', $hasCondition);
            if ($searchParams['publication_number']) $hasCondition = true;

            $this->applyConditionalFilter($q, $searchParams['doc_type'], 'applyDocTypeFilter', $hasCondition);
            if ($searchParams['doc_type']) $hasCondition = true;

            $this->applyConditionalFilter($q, $searchParams['applicable_config_no'], 'applyApplicableConfigNoFilter', $hasCondition);
            if ($searchParams['applicable_config_no']) $hasCondition = true;

            if ($searchParams['release_date_range_start'] && $searchParams['release_date_range_end']) {
                $method = $hasCondition ? 'orWhere' : 'where';
                $this->applyReleaseDateFilter($q, $searchParams['release_date_range_start'], $searchParams['release_date_range_end'], $method);
            }
        });
    }

    private function applyConditionalFilter(Builder $query, ?string $value, string $method, bool $hasCondition): void
    {
        if ($value) {
            $filterMethod = $hasCondition ? 'orWhere' : 'where';
            $this->$method($query, $value, $filterMethod);
        }
    }

    private function applySearchKeyword(Builder $query, ?string $keyword, string $method = 'where'): void
    {
        if (!$keyword) return;

        $query->$method(function (Builder $q) use ($keyword) {
            $q->where('publications.title', 'like', "%{$keyword}%")
                ->orWhere('publications.description', 'like', "%{$keyword}%")
                ->orWhere('publications.publication_no', 'like', "%{$keyword}%")
                ->orWhere('publications.type', 'like', "%{$keyword}%")
                ->orWhere('publications.status', 'like', "%{$keyword}%")
                ->orWhere('publications.link', 'like', "%{$keyword}%")
                ->orWhereHas('currentVersion', function (Builder $versionQuery) use ($keyword) {
                    $versionQuery->where('version_meta->revision', 'like', "%{$keyword}%")
                        ->orWhere('version_meta->applicable_config_no', 'like', "%{$keyword}%");
                });
        });
    }

    private function applyTitleFilter(Builder $query, ?string $title, string $method = 'where'): void
    {
        if ($title) {
            $query->$method('publications.title', 'like', "%{$title}%");
        }
    }

    private function applyPublicationNumberFilter(Builder $query, ?string $publicationNumber, string $method = 'where'): void
    {
        if ($publicationNumber) {
            $query->$method('publications.publication_no', 'like', "%{$publicationNumber}%");
        }
    }

    private function applyDocTypeFilter(Builder $query, ?string $docType, string $method = 'where'): void
    {
        if ($docType) {
            $query->$method(function (Builder $q) use ($docType) {
                $q->whereHas('docType', fn(Builder $subQ) => $subQ->where('code', $docType));
            });
        }
    }

    private function applyReleaseDateFilter(Builder $query, ?string $startDate, ?string $endDate, string $method = 'where'): void
    {
        if ($startDate && $endDate) {
            $query->$method(function (Builder $q) use ($startDate, $endDate) {
                $q->whereHas('currentVersion', function (Builder $subQ) use ($startDate, $endDate) {
                    $subQ->whereBetween('release_date', [
                        Carbon::parse($startDate),
                        Carbon::parse($endDate),
                    ]);
                });
            });
        }
    }

    private function applyApplicableConfigNoFilter(Builder $query, ?string $applicableConfigNo, string $method = 'where'): void
    {
        if ($applicableConfigNo) {
            $query->$method(function (Builder $q) use ($applicableConfigNo) {
                $q->whereHas('currentVersion', function (Builder $subQ) use ($applicableConfigNo) {
                    $subQ->where('version_meta->applicable_config_no', 'like', "%{$applicableConfigNo}%");
                });
            });
        }
    }

    private function applySorting(Builder $query, array $paginationParams): void
    {
        $sortBy = $paginationParams['sort_by'];
        $sortOrder = $paginationParams['sort_order'];

        match ($sortBy) {
            'title' => $query->orderBy('publications.title', $sortOrder),
            'publication_no' => $query->orderBy('publications.publication_no', $sortOrder),
            'revision' => $this->sortByRevision($query, $sortOrder),
            default => $query->orderBy('publications.publication_no', 'asc'),
        };
    }

    private function sortByRevision(Builder $query, string $direction): void
    {
        $query->leftJoin('versions as current_versions', function ($join) {
                $join->on('publications.id', '=', 'current_versions.publication_id')
                    ->where('current_versions.is_current', true);
            })
            ->addSelect('publications.*')
            ->addSelect(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(current_versions.version_meta, '$.revision')) as revision_sort"))
            ->orderBy('revision_sort', $direction);
    }
}
