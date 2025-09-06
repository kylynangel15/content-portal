<?php

namespace App\Features\Renditions\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RenditionPageSearchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'page_no' => $this['page_no'],
            'snippet' => $this['snippet'],
        ];
    }
}
