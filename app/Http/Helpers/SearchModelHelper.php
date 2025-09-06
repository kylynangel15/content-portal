<?php

namespace App\Http\Helpers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SearchModelHelper
{
    public static function search(Builder $query, string $searchTerm, array $columns, $model = null): Builder
    {
        if (! is_null(config('scout.driver'))) {
            return $query->where(function ($query) use ($model, $searchTerm) {
                $searchIds = $model::search($searchTerm)->get()->pluck('id');

                $table = $model->getTable();
                $query->whereIn("{$table}.id", $searchIds);
            });
        }

        if (empty($columns)) $columns = $model->getFillable();

        // Use database-specific features for more efficient search
        $driverName = DB::connection()->getDriverName();

        // For MySQL, use FULLTEXT search as a fallback
        if ($driverName === 'mysql') {
            // Check if columns have FULLTEXT indexes
            // If not, fall back to LIKE search
            try {
                $searchColumns = implode(',', $columns);
                return $query->whereRaw("MATCH({$searchColumns}) AGAINST(? IN BOOLEAN MODE)", [$searchTerm . '*']);
            } catch (\Exception $e) {
                // Fall back to LIKE search if FULLTEXT is not available
                return self::likeSearch($query, $columns, $searchTerm);
            }
        }

        // For PostgreSQL, use ts_vector
        if ($driverName === 'pgsql') {
            try {
                $searchColumns = implode(" || ' ' || ", array_map(function($col) {
                    return "COALESCE({$col}::text, '')";
                }, $columns));

                return $query->whereRaw("to_tsvector('english', {$searchColumns}) @@ to_tsquery('english', ?)", 
                    [implode(':* & ', explode(' ', $searchTerm)) . ':*']);
            } catch (\Exception $e) {
                // Fall back to LIKE search if ts_vector is not available
                return self::likeSearch($query, $columns, $searchTerm);
            }
        }

        // Fallback to LIKE for other databases
        return self::likeSearch($query, $columns, $searchTerm);
    }

    private static function likeSearch(Builder $query, array $columns, string $searchTerm): Builder
    {
        return $query->where(function ($query) use ($columns, $searchTerm) {
            foreach ($columns as $column) {
                $query->orWhere($column, 'LIKE', "%{$searchTerm}%");
            }
        });
    }

    public static function getResults(Builder $query, array $parameters, bool $shouldSortAndPaginate = true): Builder|LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);
        $sortBy = (string) ($parameters['sort_by'] ?? 'id');
        $sortDirection = (string) ($parameters['sort_order'] ?? 'asc');
        $search = (string) ($parameters['query'] ?? '');
        $filters = $parameters['filters'] ?? [];

        $model = $query->getModel();
        $table = $model->getTable();

        if (! empty($search)) {
            $query = self::search($query, $search, [], $model);
        }

        foreach ($filters as $column => $value) {
            if (! empty($value)) {
                $query->where("{$table}.{$column}", $value);
            }
        }

        /** let the service handle the sorting and paginating */
        if (! $shouldSortAndPaginate) {
            return $query;
        }

        $query->orderBy("{$table}.{$sortBy}", $sortDirection);

        return $query->paginate($perPage, ['*'], 'page', $currentPage);
    }
}
