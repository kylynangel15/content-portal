<?php

namespace App\Features\Publications\Requests\Publications;

use App\Constants\IndexRequestRules;
use App\Features\Publications\Models\Publication;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class PublicationIndexRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Publication::class);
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
            'title' => 'nullable|string',
            'publication_number' => 'nullable|string',
        ]);
    }
}
