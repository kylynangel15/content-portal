<?php

namespace App\Features\Collections\Requests\Collections;

use App\Features\Collections\Enums\CollectionStatusEnum;
use App\Features\Collections\Models\Collection;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class CollectionStoreRequest extends FormRequest
{
    use HasValidationError, HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Collection::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'required|string',
            'status' => 'required|in:' . CollectionStatusEnum::forInValidation(),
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
