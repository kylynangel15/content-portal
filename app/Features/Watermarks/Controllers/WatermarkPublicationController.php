<?php

namespace App\Features\Watermarks\Controllers;

use App\Features\Publications\Models\Publication;
use App\Features\Publications\Resources\PublicationResource;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Requests\WatermarkPublications\WatermarkPublicationIndexRequest;
use App\Features\Watermarks\Requests\WatermarkPublications\WatermarkPublicationToggleRequest;
use App\Features\Watermarks\Services\Interfaces\WatermarkPublicationServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WatermarkPublicationController extends BaseController
{
    public function __construct(
        private readonly WatermarkPublicationServiceInterface $watermarkPublicationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(WatermarkPublicationIndexRequest $request, Watermark $watermark)
    {
        $publications = $this->watermarkPublicationService->index($watermark, $request->validated());

        return ResponseHelper::success(PublicationResource::collection($publications));
    }

    public function toggle(
        WatermarkPublicationToggleRequest $request, 
        Watermark $watermark, 
        Publication $publication,
        string $action,
    ) {
        $this->watermarkPublicationService->sync($watermark, $publication, $action);

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
