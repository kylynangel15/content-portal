<?php

namespace App\Features\Collections\Requests\Collections;

use App\Constants\IndexRequestRules;
use App\Features\Collections\Models\Collection;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class CollectionIndexRequest extends FormRequest
{
    use HasValidationError, HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Collection::class);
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
