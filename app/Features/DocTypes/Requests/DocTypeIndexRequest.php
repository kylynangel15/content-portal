<?php

namespace App\Features\DocTypes\Requests;

use App\Constants\IndexRequestRules;
use Illuminate\Foundation\Http\FormRequest;

class DocTypeIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('doc-types.view');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return IndexRequestRules::RULES;
    }
}
