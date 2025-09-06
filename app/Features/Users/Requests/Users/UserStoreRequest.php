<?php

namespace App\Features\Users\Requests\Users;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;

class UserStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', User::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'organization_id' => [
                $this->role === RolesEnum::IntelsatAdmin->value ? 'nullable' : 'required',
                'exists:organizations,id',
            ],
            'company' => 'nullable|string|max:255',
            'affiliation' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'download_permission' => 'nullable|boolean',
            'role' => 'nullable|exists:roles,name'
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
