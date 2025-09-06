<?php

namespace App\Features\Users\Controllers;

use App\Features\Users\Controllers\BaseController;
use App\Features\Users\Requests\BulkImportRequest;
use App\Features\Users\Services\Interfaces\BulkImportServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BulkImportController extends BaseController
{
    public function __construct(
        private readonly BulkImportServiceInterface $bulkImportService,
    ) {
    }

    /**
     * Store multiple users.
     */
    public function import(BulkImportRequest $request)
    {
        $this->bulkImportService->import($request->validated());

        return ResponseHelper::success([], status: Response::HTTP_CREATED);
    }
}
