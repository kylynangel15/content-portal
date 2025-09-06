<?php

namespace App\Features\Departments\Controllers;

use App\Features\Departments\Models\Department;
use App\Features\Departments\Requests\DepartmentIndexRequest;
use App\Features\Departments\Requests\DepartmentStoreRequest;
use App\Features\Departments\Requests\DepartmentUpdateRequest;
use App\Features\Departments\Resources\DepartmentResource;
use App\Features\Departments\Services\Interfaces\DepartmentServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DepartmentController extends Controller
{
    public function __construct(
        private readonly DepartmentServiceInterface $departmentService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(DepartmentIndexRequest $request)
    {
        $departments = $this->departmentService->index($request->validated());

        return ResponseHelper::success(DepartmentResource::collection($departments));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DepartmentStoreRequest $request)
    {
        $department = $this->departmentService->store($request->validated());

        return ResponseHelper::success(DepartmentResource::make($department), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        Gate::authorize('view', $department);

        return ResponseHelper::success(DepartmentResource::make($department));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DepartmentUpdateRequest $request, Department $department)
    {
        $this->departmentService->update($request->validated(), $department);

        return ResponseHelper::success(DepartmentResource::make($department->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        Gate::authorize('delete', $department);

        $department->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
