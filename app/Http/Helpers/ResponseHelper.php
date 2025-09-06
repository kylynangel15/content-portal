<?php

namespace App\Http\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ResponseHelper
{
    public static function success(
        $data = null, 
        ?string $message = null, 
        int $status = Response::HTTP_OK, 
        array $meta = []
    ): JsonResponse {
        if ($data instanceof ResourceCollection || $data instanceof JsonResource) {
            return $data->additional([
                'succeed' => true,
                'message' => $message,
                'meta' => $meta,
            ])->response()->setStatusCode($status);
        }

        return response()->json([
            'succeed' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    public static function error(
        ?string $message = null, 
        $data = null, 
        int $status = Response::HTTP_INTERNAL_SERVER_ERROR, 
        array $meta = [],
        ?string $error_code = null
    ): JsonResponse {
        return response()->json([
            'succeed' => false,
            'message' => $message,
            'data' => $data,
            'error_code' => $error_code,
            'meta' => $meta,
        ], $status);
    }
}
