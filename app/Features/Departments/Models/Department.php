<?php

namespace App\Features\Departments\Models;

use App\Features\Departments\Models\Traits\DepartmentRelationTrait;
use App\Http\Traits\Models\BaseModel;
use Database\Factories\DepartmentFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Department extends BaseModel
{
    use DepartmentRelationTrait,
        HasUuids;

    protected static function newFactory()
    {
        return DepartmentFactory::new();
    }
}
