<?php

namespace App\Features\Users\Requests\Users;

use App\Constants\IndexRequestRules;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UserIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', User::class);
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
