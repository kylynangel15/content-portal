<?php

namespace App\Features\Organizations\Requests;

use App\Features\Organizations\Models\Organization;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganizationStoreRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Organization::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $createAdminAccount = $this->boolean('create_admin_account') ?? false;

        return [
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'create_admin_account' => ['nullable', 'boolean'],

            'admin_ids' => [
                Rule::requiredIf(! $createAdminAccount),
                'array',
            ],
            'admin_ids.*' => [
                Rule::requiredIf(! $createAdminAccount),
                'string',
                'exists:users,id',
            ],

            'email' => [
                Rule::requiredIf($createAdminAccount),
                'email',
                'unique:users,email',
            ],
            'first_name' => [
                Rule::requiredIf($createAdminAccount),
                'string',
            ],
            'last_name' => [
                Rule::requiredIf($createAdminAccount),
                'string',
            ],
        ];
    }
}
