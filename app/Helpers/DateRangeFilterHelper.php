<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class DateRangeFilterHelper
{
    public static function filter(Builder $query, array $parameters, string $columnName = 'created_at'): Builder
    {
        if (isset($parameters['date_range_start'])) {
            $startDate = Carbon::parse($parameters['date_range_start']);
            $endDate = Carbon::parse($parameters['date_range_end']);

            $query->whereBetween($columnName, [$startDate, $endDate]);
        }

        return $query;
    }
}