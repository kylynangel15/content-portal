<?php

namespace App\Http\Traits\Requests;

use Illuminate\Http\Exceptions\HttpResponseException;

trait HasValidationError
{
    protected function failedValidation($validator)
    {
        $response = response()->json([
            'succeed' => false,
            'errors' => $validator->errors(),
            'message' => 'Validation errors occurred'
        ], 422);

        throw new HttpResponseException($response);
    }
}
