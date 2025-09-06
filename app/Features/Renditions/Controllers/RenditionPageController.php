<?php

namespace App\Features\Renditions\Controllers;

use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;
use App\Features\Renditions\Requests\RenditionIndexRequest;
use App\Features\Renditions\Resources\RenditionPageResource;
use App\Features\Renditions\Services\Interfaces\RenditionPageServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class RenditionPageController extends BaseController
{
    public function __construct(
        private readonly RenditionPageServiceInterface $renditionPageService
    ) {
    }

    public function index(RenditionIndexRequest $request, Rendition $rendition)
    {
        $pages = $this->renditionPageService->index($request->validated(), $rendition);

        return ResponseHelper::success(RenditionPageResource::collection($pages));
    }

    public function show(RenditionPage $renditionPage)
    {
        $page = $this->renditionPageService->show($renditionPage);

        return ResponseHelper::success(RenditionPageResource::make($page));
    }
}
