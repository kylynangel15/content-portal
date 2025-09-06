<?php

namespace App\Features\AccessRequests\Requests;

use App\Constants\IndexRequestRules;
use App\Features\Roles\Enums\PermissionsEnum;
use Illuminate\Foundation\Http\FormRequest;

class ListAccessRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(PermissionsEnum::SettingsRequestsView);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indexRules =  IndexRequestRules::RULES;

        return array_merge($indexRules, []);
    }
}
