<?php

namespace App\Features\DocTypes\Controllers;

use App\Features\DocTypes\Models\DocType;
use App\Features\DocTypes\Requests\DocTypeIndexRequest;
use App\Features\DocTypes\Requests\DocTypeStoreRequest;
use App\Features\DocTypes\Requests\DocTypeUpdateRequest;
use App\Features\DocTypes\Resources\DocTypeResource;
use App\Features\DocTypes\Services\Interfaces\DocTypeServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DocTypeController extends BaseController
{
    public function __construct(
        private readonly DocTypeServiceInterface $doctypeService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(DocTypeIndexRequest $request)
    {
        $doctypes = $this->doctypeService->index($request->validated());

        return ResponseHelper::success(DocTypeResource::collection($doctypes));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DocTypeStoreRequest $request)
    {
        $doctype = $this->doctypeService->store($request->validated());

        return ResponseHelper::success(DocTypeResource::make($doctype), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(DocType $docType)
    {
        Gate::authorize('view', $docType);

        return ResponseHelper::success(DocTypeResource::make($docType));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DocTypeUpdateRequest $request, DocType $docType)
    {
        $this->doctypeService->update($request->validated(), $docType);

        return ResponseHelper::success(DocTypeResource::make($docType->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocType $docType)
    {
        Gate::authorize('delete', $docType);

        $docType->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
