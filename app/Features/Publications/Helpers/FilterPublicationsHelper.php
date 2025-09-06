<?php

namespace App\Features\Publications\Helpers;

use App\Helpers\DateRangeFilterHelper;
use Illuminate\Database\Eloquent\Builder;

class FilterPublicationsHelper
{
    public static function filter(Builder $query, array $parameters): array
    {
        if (isset($parameters['filters']['doc_type'])) {
            $docTypes = explode(',', $parameters['filters']['doc_type']);

            $query->whereHas('docType', function ($query) use ($docTypes) {
                $query->whereIn('code', $docTypes);
            });

            unset($parameters['filters']['doc_type']);
        }

        if (isset($parameters['filters']['organizations'])) {
            $organizationIds = explode(',', $parameters['filters']['organizations']);

            $query->whereHas('collections', function ($collectionQuery) use ($organizationIds) {
                $collectionQuery->whereHas('organizations', function ($orgQuery) use ($organizationIds) {
                    $orgQuery->whereIn('organizations.id', $organizationIds);
                });
            });

            unset($parameters['filters']['organizations']);
        }

        if (isset($parameters['date_range_start'])) {
            $query->whereHas('currentVersion', function ($query) use ($parameters) {
                return DateRangeFilterHelper::filter($query, $parameters, 'release_date');
            });
        }

        return [
            $query,
            $parameters
        ];
    }
}