<?php

namespace App\Features\Watermarks\Controllers;

use App\Features\Watermarks\Controllers\BaseController;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Resources\WatermarkResource;
use App\Features\Watermarks\Services\Interfaces\WatermarkServiceInterface;
use App\Http\Helpers\ResponseHelper;
use App\Features\Watermarks\Requests\Watermarks\WatermarkIndexRequest;
use App\Features\Watermarks\Requests\Watermarks\WatermarkStoreRequest;
use App\Features\Watermarks\Requests\Watermarks\WatermarkUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class WatermarkController extends BaseController
{
    public function __construct(
        private readonly WatermarkServiceInterface $watermarkService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(WatermarkIndexRequest $request)
    {
        $watermarks = $this->watermarkService->index($request->validated());

        return ResponseHelper::success(WatermarkResource::collection($watermarks));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(WatermarkStoreRequest $request)
    {
        $watermark = $this->watermarkService->store($request->validated());

        return ResponseHelper::success(WatermarkResource::make($watermark), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Watermark $watermark)
    {
        Gate::authorize('view', $watermark);

        return ResponseHelper::success(WatermarkResource::make($watermark));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(WatermarkUpdateRequest $request, Watermark $watermark)
    {
        if ($watermark->is_default) {
            return ResponseHelper::error('Cannot update default watermark', 403);
        }

        $this->watermarkService->update($request->validated(), $watermark);

        return ResponseHelper::success(WatermarkResource::make($watermark->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Watermark $watermark)
    {
        if ($watermark->is_default) {
            return ResponseHelper::error('Cannot delete default watermark', 403);
        }

        Gate::authorize('delete', $watermark);

        $this->watermarkService->delete($watermark);

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
