<?php

namespace App\Features\Departments\Models\Traits;

use App\Features\Users\Models\User;

trait DepartmentRelationTrait
{
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
