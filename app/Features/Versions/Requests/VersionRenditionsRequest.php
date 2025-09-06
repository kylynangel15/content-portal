<?php

namespace App\Features\Versions\Requests;

use App\Constants\IndexRequestRules;
use Illuminate\Foundation\Http\FormRequest;

class VersionRenditionsRequest extends FormRequest
{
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
        $indexRules =  IndexRequestRules::RULES;

        return array_merge($indexRules, []);
    }
}
