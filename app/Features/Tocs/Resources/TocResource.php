<?php

namespace App\Features\Tocs\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TocResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'parents' => $this->whenLoaded('parent'),
            'childrens' => TocResource::collection($this->whenLoaded('children')),
            'page_no' => $this->page_no ? "#page{$this->page_no}-div" : null,
            'order' => $this->order,
            'description' => $this->description,
            'version_id' => $this->rendition->version_id,
            'rendition_id' => $this->rendition_id,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
