<?php

namespace App\Constants;

class IndexRequestRules
{
    public const RULES = [
        'per_page' => 'nullable|integer',
        'current_page' => 'nullable|integer',
        'sort_by' => 'nullable|string',
        'sort_order' => 'in:asc,desc',
        'query' => 'nullable|string',
        'filters' => 'nullable|array',
        'filters.*' => 'nullable|string',
    ];
}