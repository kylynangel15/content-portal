<?php

namespace App\Features\Publications\Requests\Publications;

use App\Features\Publications\Models\Publication;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;

class PublicationSearchRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('search', Publication::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mode' => 'nullable|in:AND,OR',
            'search_keyword' => 'nullable|string',
            'publication_title' => 'nullable|string',
            'publication_number' => 'nullable|string',
            'doc_type' => 'nullable|exists:doc_types,code',
            'applicable_config_no' => 'nullable|string',
            'release_date_range_start' => 'nullable|date',
            'release_date_range_end' => 'nullable|required_with:release_date_range_start|date|after_or_equal:release_date_range_start',
            'per_page' => 'nullable|integer',
            'current_page' => 'nullable|integer',
            'sort_by' => 'nullable|string|in:title,publication_no,revision',
            'sort_order' => 'nullable|string|in:asc,desc',
        ];
    }
}
