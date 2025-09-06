<?php

namespace App\Features\Users\Requests\Users;

use App\Constants\IndexRequestRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Request;

class OrganizationAdminIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user()->isAnIntelsatAdmin()) {
            return true;
        }

        $organizationId = Request::header('X-Header-Organization');

        if ($this->user()->isAdminInOrganization($organizationId)) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indexRules = IndexRequestRules::RULES;

        if ($this->user()->isAnIntelsatAdmin()) {
            $indexRules['organization_id'] = 'nullable|exists:organizations,id';
        }

        return array_merge($indexRules, []);
    }
}
