<?php

namespace App\Features\Users\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('user'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $this->route('user'),
            'phone_number' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'organization_id' => 'sometimes|exists:organizations,id',
            'company' => 'nullable|string|max:255',
            'affiliation' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'download_permission' => 'nullable|boolean',
            'role' => 'sometimes|exists:roles,name'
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
