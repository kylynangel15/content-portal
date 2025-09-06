<?php

namespace App\Features\Supersedes\Controllers;

use App\Features\Publications\Controllers\BaseController;
use App\Features\Supersedes\Requests\SupersedesStoreRequest;
use App\Features\Supersedes\Services\Interfaces\SupersedeServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;

class SupersedeController extends BaseController
{
    public function __construct(
        private readonly SupersedeServiceInterface $supersedeServiceInterface
    ) {
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(SupersedesStoreRequest $request)
    {
        $this->supersedeServiceInterface->store($request->validated());

        return ResponseHelper::success([], __('supersedes.created'), Response::HTTP_CREATED);
    }
}
