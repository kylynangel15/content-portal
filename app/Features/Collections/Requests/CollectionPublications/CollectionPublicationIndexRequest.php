<?php

namespace App\Features\Collections\Requests\CollectionPublications;

use App\Constants\IndexRequestRules;
use Illuminate\Foundation\Http\FormRequest;

class CollectionPublicationIndexRequest extends FormRequest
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
        $indexRules = IndexRequestRules::RULES;

        return array_merge($indexRules, [
            'date_range_start' => 'nullable|date',
            'date_range_end' => 'nullable|required_with:date_range_start|date|after_or_equal:date_range_start',
        ]);
    }
}
