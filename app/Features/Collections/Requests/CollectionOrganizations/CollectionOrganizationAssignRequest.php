<?php

namespace App\Features\Collections\Requests\CollectionOrganizations;

use Illuminate\Foundation\Http\FormRequest;

class CollectionOrganizationAssignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('assignToOrganization', $this->route('collection'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'organization_ids' => 'required|array|min:1',
            'organization_ids.*' => 'required|string|exists:organizations,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organization_ids.required' => 'At least one organization must be selected.',
            'organization_ids.array' => 'Organization IDs must be provided as an array.',
            'organization_ids.min' => 'At least one organization must be selected.',
            'organization_ids.*.required' => 'Each organization ID is required.',
            'organization_ids.*.string' => 'Each organization ID must be a string.',
            'organization_ids.*.exists' => 'One or more selected organizations do not exist.',
        ];
    }
}
