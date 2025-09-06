<?php

namespace App\Features\Publications\Requests\FileUploads;

use Illuminate\Foundation\Http\FormRequest;

class FileUploadCompleteMultipartUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'upload_id' => ['required', 'string'],
            'key' => ['required', 'string'],
            'parts' => ['required', 'array'],
            'parts.*.ETag' => ['required', 'string'],
            'parts.*.PartNumber' => ['required', 'integer'],
        ];
    }
}
