<?php

namespace App\Features\Departments\Services\Interfaces;

use App\Features\Departments\Models\Department;

interface DepartmentServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, Department $department);
}