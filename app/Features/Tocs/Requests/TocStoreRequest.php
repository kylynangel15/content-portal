<?php

namespace App\Features\Tocs\Requests;

use App\Features\Tocs\Models\Toc;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class TocStoreRequest extends FormRequest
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
            'rendition_id' => ['required', 'string', 'exists:renditions,id'],
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'string', 'exists:tocs,id'],
            'page_no' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'order.unique' => 'The order must be unique within the same parent level.',
        ];
    }
}
