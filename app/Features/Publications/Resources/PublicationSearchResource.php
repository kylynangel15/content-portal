<?php

namespace App\Features\Publications\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicationSearchResource extends JsonResource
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
            'title' => $this->title,
            'publication_number' => $this->publication_no,
            'description' => $this->description,
            'status' => $this->status,
            'link' => $this->link,
            'doc_type' => $this->whenLoaded('docType', fn () => $this->docType->title),
            'revision' => $this->whenLoaded('currentVersion', fn () => $this->currentVersion->version_meta['revision'] ?? null),
            'applicable_config_no' => $this->whenLoaded('currentVersion', fn () => $this->currentVersion->version_meta['applicable_config_no'] ?? null),
            'custom_cover_photo_path' => $this->custom_cover_photo_path,
            'cover_photo_url' => $this->cover_photo_url,
            'is_favorite' => $this->is_favorite,
            'release_date' => $this->whenLoaded('currentVersion', fn () => $this->currentVersion->release_date),
            'current_version_id' => $this->getCurrentVersionId(),
            'rendition_id' => $this->getRenditionId(),
            'rendition_page_id' => $this->getRenditionPageId(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Get current version ID with fail-safe
     */
    private function getCurrentVersionId(): ?string
    {
        return $this->relationLoaded('currentVersion') && $this->currentVersion
            ? $this->currentVersion->id
            : null;
    }

    /**
     * Get rendition ID with fail-safe
     */
    private function getRenditionId(): ?string
    {
        return $this->relationLoaded('currentVersion')
            && $this->currentVersion
            && $this->currentVersion->relationLoaded('currentRendition')
            && $this->currentVersion->currentRendition
            ? $this->currentVersion->currentRendition->id
            : null;
    }

    /**
     * Get rendition page ID with fail-safe (page_no = 1)
     */
    private function getRenditionPageId(): ?string
    {
        if (
            $this->relationLoaded('currentVersion') &&
            $this->currentVersion &&
            $this->currentVersion->relationLoaded('currentRendition') &&
            $this->currentVersion->currentRendition &&
            $this->currentVersion->currentRendition->relationLoaded('renditionPages')
        ) {
            return optional($this->currentVersion->currentRendition->renditionPages->first())->id;
        }

        return null;
    }
}
