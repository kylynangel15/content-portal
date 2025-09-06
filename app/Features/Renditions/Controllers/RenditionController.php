<?php

namespace App\Features\Renditions\Controllers;

use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Requests\RenditionUpdateCoverPhotoRequest;
use App\Features\Renditions\Resources\RenditionResource;
use App\Features\Renditions\Services\Interfaces\RenditionServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class RenditionController extends BaseController
{
    public function __construct(
        private readonly RenditionServiceInterface $renditionService
    ) {
    }

    public function updateCoverPhoto(RenditionUpdateCoverPhotoRequest $request, Rendition $rendition)
    {
        $rendition = $this->renditionService->updateCoverPhoto($rendition, $request->file('cover_photo'));

        return ResponseHelper::success(RenditionResource::make($rendition));
    }
}
