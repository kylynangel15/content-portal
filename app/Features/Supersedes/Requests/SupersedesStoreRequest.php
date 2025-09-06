<?php

namespace App\Features\Supersedes\Requests;

use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Shakewellagency\ContentPortalPdfParser\Enums\RenditionTypeEnum;

class SupersedesStoreRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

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
            'version_id' => ['required', 'exists:versions,id'],
            'rendition_type' => ['nullable', 'required', 'in:' . RenditionTypeEnum::forInValidation()],
            'file_name' => ['nullable', 'string'],
            'file_path' => ['nullable', 'string'],
        ];
    }
}
