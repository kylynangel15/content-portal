<?php

namespace App\Features\Auth\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
            ],
            'position' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'department_id' => ['nullable', 'string', 'max:255'],
        ];
    }


    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email is not valid.',
            'email.max' => 'Email is too long.',
            'email.unique' => 'Email already exists.',
            'phone_number.string' => 'Phone number is not valid.',
            'phone_number.max' => 'Phone number is too long.',
            'company.string' => 'Company is not valid.',
            'company.max' => 'Company is too long.',
            'department_id.string' => 'Department ID is not valid.',
            'department_id.max' => 'Department ID is too long.',
            'position.string' => 'Position is not valid.',
            'position.max' => 'Position is too long.',
        ];
    }
}