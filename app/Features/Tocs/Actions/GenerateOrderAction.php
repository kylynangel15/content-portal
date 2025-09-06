<?php

namespace App\Features\Tocs\Actions;

use App\Features\Tocs\Models\Toc;

class GenerateOrderAction
{
    /**
     * Validate that the order is unique within the parent scope
     */
    public function execute(?string $parentId, string $renditionId):int
    {
        $lastTOC = Toc::where('parent_id', $parentId)->where('rendition_id', $renditionId)->orderByDesc('order')->first();
        return ++$lastTOC->order;
    }
}
