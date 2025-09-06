<?php

namespace App\Features\Publications\Requests\Publications;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Shakewellagency\ContentPortalPdfParser\Enums\RenditionTypeEnum;

class PublicationStoreRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Publication::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'publication_no' => [
                'required', 
                'string', 
                'max:255',
                // Rule::unique('publications', 'publication_no')->whereNull('deleted_at'), 
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:' . PublicationTypeEnum::forInValidation()],
            'watermark_id' => ['nullable', 'uuid', 'exists:watermarks,id'],
            'revision' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'doc_type_id' => ['nullable', 'max:255', 'exists:doc_types,id'],
            'applicable_config_no' => ['nullable', 'string', 'max:255'],
            'issue_at' => ['nullable', 'date', 'max:255'],
            'release_date' => ['nullable', 'date'],
            'rendition_type' => ['required', 'in:' . RenditionTypeEnum::forInValidation()],
            'file_name' => ['required', 'string'],
            'file_path' => ['required', 'string'], 
            //TODO:: add validation if file_path does not exist in s3
            'collection_ids' => 'nullable|array',
            'collection_ids.*' => 'string|exists:collections,id',
            'associated_publication_ids' => 'nullable|array',
            'associated_publication_ids.*' => 'string|exists:publications,id',
            'status' => ['nullable', 'in:' . PublicationStatusEnum::forInValidation()],
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if (! $this->has('status')) {
            $this->merge(['status' => PublicationStatusEnum::Draft->value]);
        }
    }
}
