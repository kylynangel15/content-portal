<?php

namespace App\Features\Renditions\Resources;

use App\Features\Renditions\Helpers\PageContentHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RenditionPageIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $content = PageContentHelper::preparePageWithWatermark($this->id);

        return [
            "id" => $this->id,
            "slug" => $this->slug,
            "page_no" => $this->page_no,
            "height" => $this->height,
            "width" => $this->width,
            "unit" => $this->unit,
            "version_id" => $this->rendition->version_id,
            "rendition_id" => $this->rendition_id,
            "is_parsed" => $this->is_parsed,
            "content" => $content,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "deleted_at" => $this->deleted_at,
        ];
    }
}
