<?php

namespace App\Features\Organizations\Requests\OrganizationRoles;

use App\Constants\IndexRequestRules;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class OrganizationRoleIndexRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indexRules = IndexRequestRules::RULES;

        return array_merge($indexRules, []);
    }
}
