<?php

namespace App\Features\Notifications\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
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
            'type' =>  class_basename($this->type),
            'message' => $this->data['message'],
            'date' => $this->created_at,
            'read_at' => $this->read_at,
            'data' => $this->data['data'] ?? null,
        ];
    }
}
