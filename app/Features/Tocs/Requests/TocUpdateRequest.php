<?php

namespace App\Features\Tocs\Requests;

use App\Features\Tocs\Models\Toc;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TocUpdateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'string', 'exists:tocs,id'],
            'page_no' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }
}
