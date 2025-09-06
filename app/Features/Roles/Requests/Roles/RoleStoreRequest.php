<?php

namespace App\Features\Roles\Requests\Roles;

use App\Features\Roles\Models\Role;
use App\Features\Users\Rules\UserBelongsToOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\Rule;

class RoleStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Role::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $organizationId = $this->input('organization_id');
        $createUserAccount = $this->boolean('create_user_account') ?? false;

        return [
            'name' => [
                'required',
                'string',
                'unique:roles,name'
            ],
            'description' => [
                'nullable',
                'string',
            ],
            // 'permissions' => 'nullable|array',
            // 'permissions.*' => 'integer|exists:permissions,name',
            'organization_id' => [
                'required',
                'string',
                'exists:organizations,id'
            ],
            'create_user_account' => ['nullable', 'boolean'],
            'user_ids' => [
                Rule::requiredIf(! $createUserAccount),
                'array'
            ],
            'user_ids.*' => [
                Rule::requiredIf(! $createUserAccount),
                'string', 
                'exists:users,id',
                new UserBelongsToOrganization($organizationId)
            ],
            'email' => [
                'nullable',
                Rule::requiredIf($createUserAccount),
                'email',
                'unique:users,email',
            ],
            'first_name' => [
                'nullable',
                Rule::requiredIf($createUserAccount),
                'string',
            ],
            'last_name' => [
                'nullable',
                Rule::requiredIf($createUserAccount),
                'string',
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if (! $this->user()->isAnIntelsatAdmin()) {
            $this->merge(['organization_id' => Request::header('X-Header-Organization')]);
        }
    }
}
