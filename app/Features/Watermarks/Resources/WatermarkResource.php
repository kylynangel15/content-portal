<?php

namespace App\Features\Watermarks\Resources;

use App\Features\Watermarks\Transformers\FontSizeTransformer;
use App\Http\Helpers\TemporaryAssetUrlHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class WatermarkResource extends JsonResource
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
            'type' => $this->type,
            'value' => $this->value,
            'image_path' => $this->image_path,
            'image_url' => $this->image_url,
            'font_size' => $this->font_size,
            'font_size_label' => FontSizeTransformer::toStringRepresentation($this->font_size),
            'color' => $this->color,
            'opacity' => $this->opacity,
            'rotate' => $this->rotate,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
