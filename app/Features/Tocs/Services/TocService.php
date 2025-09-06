<?php

namespace App\Features\Tocs\Services;

use App\Features\Publications\Models\Publication;
use App\Features\Tocs\Actions\GenerateOrderAction;
use App\Features\Tocs\Models\Toc;
use App\Features\Tocs\Services\Interfaces\TocServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TocService implements TocServiceInterface
{
    public function __construct(
        private readonly GenerateOrderAction $generateOrderAction
    ) {
    }

    /**
     * Get TOCs with parameters:
     * - query: Search in name and description
     * - sort_by: Field to sort by (default: order)
     * - sort_order: asc/desc (default: asc)
     * - per_page: Items per page for pagination
     * - current_page: Current page number
     * - filters[version_id]: Filter by version ID
     * - filters[rendition_id]: Filter by rendition ID
     */
    public function index(Publication $publication, array $parameters): Collection|LengthAwarePaginator
    {
        $filters = $parameters['filters'] ?? [];
        
        $query = Toc::query()->with([
                    'children',
                    'children.children',
                    'children.children.children',
                ]);

        if (!empty($filters['rendition_id'])) {
            $query->where('rendition_id', $filters['rendition_id']);
        } elseif (!empty($filters['version_id'])) {
            $query->whereHas('rendition', function ($renditionQuery) use ($filters) {
                $renditionQuery->where('version_id', $filters['version_id'])
                              ->where('is_current', true);
            });
        } else {
            $query->join('renditions', 'tocs.rendition_id', '=', 'renditions.id')
                  ->join('versions', 'renditions.version_id', '=', 'versions.id')
                  ->where('renditions.is_current', true)
                  ->where('versions.is_current', true)
                  ->where('versions.publication_id', $publication->id)
                  ->select('tocs.*'); // Avoid column conflicts
        }

        $query->whereNull('tocs.parent_id');

        if (isset($parameters['query'])) {
            $query->where(function ($q) use ($parameters) {
                $q->where('tocs.name', 'like', '%' . $parameters['query'] . '%')
                  ->orWhere('tocs.description', 'like', '%' . $parameters['query'] . '%');
            });
        }

        $sortBy = $parameters['sort_by'] ?? 'order';
        $sortOrder = $parameters['sort_order'] ?? 'asc';
        // Qualify the sort column with table prefix when using JOINs
        if (empty($filters['rendition_id']) && empty($filters['version_id'])) {
            $query->orderBy('tocs.' . $sortBy, $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        if (isset($parameters['per_page'])) {
            $perPage = (int) $parameters['per_page'];
            $currentPage = (int) ($parameters['current_page'] ?? 1);
            
            return $query->paginate($perPage, ['*'], 'page', $currentPage);
        }

        return $query->get();
    }

    /**
     * Store TOC with parameters:
     * - rendition_id: Required, must exist in renditions table
     * - name: Required, string
     * - parent_id: Optional, must exist in tocs table
     * - page_no: Optional, integer
     * - order: Required, integer, must be unique within parent scope
     * - description: Optional, string
     */
    public function store(array $payload): Toc
    {
        $payload['order'] = $this->generateOrderAction->execute($payload['parent_id'], $payload['rendition_id']);
        $toc = Toc::create($payload);        
        $toc->load(['parent', 'children']);
        
        return $toc;
    }

    /**
     * Update TOC with parameters:
     * - name: Required, string
     * - parent_id: Optional, must exist in tocs table
     * - page_no: Optional, integer
     * - order: Required, integer, must be unique within parent scope
     * - description: Optional, string
     */
    public function update(array $payload, Toc $toc): Toc
    {
        $toc->update($payload);
        $toc->load(['parent', 'children']);
        
        return $toc;
    }
}
