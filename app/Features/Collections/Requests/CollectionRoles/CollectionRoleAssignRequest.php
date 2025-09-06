<?php

namespace App\Features\Collections\Requests\CollectionRoles;

use App\Constants\SyncActions;
use App\Features\Collections\Rules\RoleBelongsToOrganization;
use App\Features\Organizations\Models\Organization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CollectionRoleAssignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('assignToOrganizationRoles', $this->route('collection'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $organization = $this->route('organization');

        return [
            'role_ids' => ['required', 'array'],
            'role_ids.*' => [
                'required',
                'exists:roles,id',
                new RoleBelongsToOrganization($organization),
            ],
            'action' => ['sometimes', Rule::in(SyncActions::VALID_ACTIONS)],
        ];
    }
}
