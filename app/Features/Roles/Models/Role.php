<?php

namespace App\Features\Roles\Models;

use App\Features\Roles\Models\Traits\RoleRelationTrait;
use App\Features\Roles\Observers\RoleObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use Spatie\Permission\Models\Role as SpatieRole;

#[ObservedBy([RoleObserver::class])]
class Role extends SpatieRole
{
    use Searchable,
        RoleRelationTrait;

    protected $fillable = [
        'public_name',
        'name',
        'guard_name',
        'description',
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
