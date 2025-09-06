<?php

namespace App\Features\Favorites\Controllers;

use App\Features\Favorites\Requests\FavoriteIndexRequest;
use App\Features\Favorites\Requests\FavoriteToggleRequest;
use App\Features\Favorites\Resources\FavoriteResource;
use App\Features\Favorites\Services\Interfaces\FavoriteServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FavoriteController extends BaseController
{
    public function __construct(
        private readonly FavoriteServiceInterface $favoriteService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(FavoriteIndexRequest $request)
    {
        $favorites = $this->favoriteService->index($request->validated());

        return FavoriteResource::collection($favorites);
    }

    public function toggle(FavoriteToggleRequest $request)
    {
        $favorite = $this->favoriteService->toggle($request->validated());

        $model = ucfirst($request->validated('type'));
        $action = $favorite ? 'added' : 'removed';
        $statusCode = $favorite ? Response::HTTP_CREATED : Response::HTTP_NO_CONTENT;

        return ResponseHelper::success(
            [], 
            __('favorites.toggle', ['model' => $model, 'action' => $action]), 
            $statusCode
        );
    }
}
