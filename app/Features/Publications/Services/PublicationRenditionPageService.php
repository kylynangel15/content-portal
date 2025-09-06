<?php

namespace App\Features\Publications\Services;

use App\Features\Publications\Services\Interfaces\PublicationRenditionPageServiceInterface;
use App\Features\Publications\Models\Publication;
use App\Features\Renditions\Models\RenditionPage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicationRenditionPageService implements PublicationRenditionPageServiceInterface
{
    public function index(Publication $publication, array $parameters)
    {
        $filters = $parameters['filters'] ?? [];

        $query = RenditionPage::query();

        if (! empty($filters['rendition_id'])) {
            $query->where('rendition_id', $filters['rendition_id']);
        } elseif (! empty($filters['version_id'])) {
            $query->whereHas('rendition', function ($renditionQuery) use ($filters) {
                $renditionQuery->where('version_id', $filters['version_id'])
                            ->where('is_current', true);
            });
        } else {
            $query->join('renditions', 'rendition_pages.rendition_id', '=', 'renditions.id')
                ->join('versions', 'renditions.version_id', '=', 'versions.id')
                ->where('renditions.is_current', true)
                ->where('versions.is_current', true)
                ->where('versions.publication_id', $publication->id)
                ->select('rendition_pages.*'); // Avoid column conflicts
        }

        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);
        $sortBy = (string) ($parameters['sort_by'] ?? 'page_no');
        $sortDirection = (string) ($parameters['sort_order'] ?? 'asc');
        $search = (string) ($parameters['query'] ?? '');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('content_value', 'like', '%' . $search . '%');
            });
        }

        $query->orderBy($sortBy, $sortDirection);

        return $query->paginate($perPage, ['*'], 'page', $currentPage);
    }

    public function search(Publication $publication, array $parameters): LengthAwarePaginator
    {
        $searchTerm = (string) ($parameters['query'] ?? '');
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        if (empty($searchTerm)) {
            return new LengthAwarePaginator(
                collect(),
                0,
                $perPage,
                $currentPage
            );
        }

        // Use database query to filter results directly instead of loading all pages
        $query = $this->buildSearchQuery($publication, $parameters, $searchTerm);

        // Get total count for pagination
        $total = $query->count();

        // Get paginated results
        $pages = $query->skip(($currentPage - 1) * $perPage)
                    ->take($perPage)
                    ->get();

        // Process results to generate snippets
        $results = $this->processSearchResults($pages, $searchTerm);

        return new LengthAwarePaginator(
            $results,
            $total,
            $perPage,
            $currentPage
        );
    }

    /**
     * Build the search query with proper filtering and optimization.
     */
    private function buildSearchQuery(Publication $publication, array $parameters, string $searchTerm): Builder
    {
        $filters = $parameters['filters'] ?? [];

        $query = RenditionPage::query()
            ->select(['rendition_pages.id', 'rendition_pages.page_no', 'rendition_pages.content_value'])
            ->orderBy('rendition_pages.page_no', 'asc');

        $this->applyFilterConditions($query, $publication, $filters);
        $this->applySearchCondition($query, $searchTerm);

        return $query;
    }

    /**
     * Apply filtering logic based on rendition/version/publication hierarchy.
     */
    private function applyFilterConditions(Builder $query, Publication $publication, array $filters): void
    {
        // Apply filtering logic based on the hierarchy and is_current flags
        if (! empty($filters['rendition_id'])) {
            // Scenario 3: Get pages from specific rendition (regardless of is_current)
            $query->where('rendition_pages.rendition_id', $filters['rendition_id']);
        } elseif (! empty($filters['version_id'])) {
            // Scenario 2: Get pages from current rendition of specific version
            $query->join('renditions', 'rendition_pages.rendition_id', '=', 'renditions.id')
                ->where('renditions.version_id', $filters['version_id'])
                ->where('renditions.is_current', true);
        } else {
            // Scenario 1 (Optimized): Use JOINs for better performance on most common case
            $query->join('renditions', 'rendition_pages.rendition_id', '=', 'renditions.id')
                ->join('versions', 'renditions.version_id', '=', 'versions.id')
                ->where('renditions.is_current', true)
                ->where('versions.is_current', true)
                ->where('versions.publication_id', $publication->id);
        }
    }

    /**
     * Apply full-text or fallback LIKE search condition to the query.
     */
    private function applySearchCondition(Builder $query, string $searchTerm): void
    {
        try {
            $hasSpecialCharacters = preg_match('/[^a-zA-Z0-9]/', $searchTerm);

            // handle MySQL Full-Text search limitation on special characters: https://app.clickup.com/t/86czbxj3e
            if ($hasSpecialCharacters) {
                $query->where('rendition_pages.content_value', 'like', '%' . $searchTerm . '%');
            } else {
                // Try to use fulltext search for better performance
                $query->whereRaw(
                    'MATCH(rendition_pages.content_value) AGAINST(? IN BOOLEAN MODE)',
                    [$searchTerm . '*']
                );
            }
        } catch (\Exception $e) {
            // Fall back to LIKE search if fulltext is not available
            $query->where('rendition_pages.content_value', 'like', '%' . $searchTerm . '%');
        }
    }

    /**
     * Process search results to generate snippets
     */
    private function processSearchResults($pages, string $term, int $radius = 50): array
    {
        $term = preg_quote($term, '/');
        $results = [];

        foreach ($pages as $page) {
            preg_match_all("/(.{0,{$radius}}\b{$term}\b.{0,{$radius}})/iu", $page->content_value, $matches);

            foreach ($matches[1] as $match) {
                $results[] = [
                    'id' => $page->id,
                    'page_no' => $page->page_no,
                    'snippet' => '...' . trim($match) . '...',
                ];
            }

            // If no matches found with word boundaries, try without them
            if (empty($matches[1])) {
                preg_match_all("/(.{0,{$radius}}{$term}.{0,{$radius}})/iu", $page->content_value, $matches);

                foreach ($matches[1] as $match) {
                    $results[] = [
                        'id' => $page->id,
                        'page_no' => $page->page_no,
                        'snippet' => '...' . trim($match) . '...',
                    ];
                }
            }
        }

        return $results;
    }
}
