<?php

namespace App\Features\Collections\Requests\Collections;

use App\Features\Collections\Enums\CollectionStatusEnum;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class CollectionUpdateRequest extends FormRequest
{
    use HasValidationError, HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('collection'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
            'status' => 'sometimes|in:' . CollectionStatusEnum::forInValidation(),
            'publication_ids' => 'nullable|array',
            'publication_ids.*' => 'string|exists:publications,id',
            'cover_ids' => 'nullable|array',
            'cover_ids.*' => 'string|exists:publications,id',
            'role_ids' => 'nullable|array',
            'role_ids.*' => 'integer|exists:roles,id',
            'organization_ids' => 'nullable|array',
            'organization_ids.*' => 'string|exists:organizations,id',
        ];
    }
}
