<?php

namespace App\Features\Departments\Services;

use App\Features\Departments\Models\Department;
use App\Features\Departments\Services\Interfaces\DepartmentServiceInterface;
use App\Http\Helpers\SearchModelHelper;

class DepartmentService implements DepartmentServiceInterface
{
    public function index(array $parameters)
    {
        return SearchModelHelper::getResults(Department::query(), $parameters);
    }

    public function store(array $payload)
    {
        $department = Department::create($payload);

        return $department;
    }

    public function update(array $payload, Department $department)
    {
        $department = $department->update($payload);

        return $department;
    }
}