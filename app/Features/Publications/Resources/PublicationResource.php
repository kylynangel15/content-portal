<?php

namespace App\Features\Publications\Resources;

use App\Features\DocTypes\Resources\DocTypeResource;
use App\Features\Versions\Resources\VersionResource;
use App\Features\Watermarks\Models\Watermark;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $revision = null;
        $issueAt = null;

        if ($this->currentVersion) {
            $revision = $this->currentVersion->versionMeta['revision'] ?? null;
            $issueAt = $this->currentVersion->issue_at;
        }

        return [
            'id' => $this->id,
            'publication_number' => $this->publication_no,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'link' => $this->link,
            'revision' => $revision,
            'issue_at' => $issueAt,
            'is_favorite' => $this->is_favorite,
            'has_supersede' => $this->has_supersede,
            'cover_photo_url' => $this->cover_photo_url,
            'associated_publications_count' => $this->associated_publications_count,
            'associated_publications' => PublicationResource::collection($this->whenLoaded('associatedPublications')),
            'collections_count' => $this->collections_count,
            'docType' => new DocTypeResource($this->whenLoaded('docType')),
            'current_version' => new VersionResource($this->whenLoaded('currentVersion')),
            'versions' => VersionResource::collection($this->whenLoaded('versions')),
            'collections' => $this->whenLoaded('collections', function() {
                return $this->collections->map(function($collection) {
                    return [
                        'id' => $collection->id,
                        'name' => $collection->name
                    ];
                });
            }),
            'watermark' => $this->whenLoaded('watermarks', function() {
                /**
                 *  Reference: PageContentHelper
                 *  If a version is superseded, all of its previous renditions will be marked as superseded, except for the current one.
                 */
                if ($this->currentVersion->is_supersede) {
                    return Watermark::where('is_default', true)->first();
                }

                // latest watermark for now
                return $this?->watermarks()->latest()->first();
            }),
        ];
    }
}
