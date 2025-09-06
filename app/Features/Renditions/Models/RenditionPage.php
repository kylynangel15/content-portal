<?php

namespace App\Features\Renditions\Models;

use App\Http\Traits\Models\BaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Scout\Searchable;

class RenditionPage extends BaseModel
{
    use Searchable,
        HasUuids;

    protected function casts(): array
    {
        return [
            'is_parsed' => 'boolean',
        ];
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'content' => $this->content,
        ];
    }

    public function rendition()
    {
        return $this->belongsTo(Rendition::class);
    }
}
