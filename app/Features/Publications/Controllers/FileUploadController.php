<?php

namespace App\Features\Publications\Controllers;

use App\Features\Publications\Requests\FileUploads\FileUploadCompleteMultipartUploadRequest;
use App\Features\Publications\Requests\FileUploads\FileUploadCreateMultipartUploadRequest;
use App\Features\Publications\Services\Interfaces\FileUploadServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class FileUploadController extends BaseController
{
    public function __construct(
        private readonly FileUploadServiceInterface $fileUploadService
    ) {
    }

    public function createMultipartUpload(FileUploadCreateMultipartUploadRequest $request)
    {
        $result = $this->fileUploadService->createMultipartUpload($request->validated());

        return ResponseHelper::success($result);
    }

    public function completeMultipartUpload(FileUploadCompleteMultipartUploadRequest $request)
    {
        $result = $this->fileUploadService->completeMultipartUpload($request->validated());

        return ResponseHelper::success($result);
    }
}
