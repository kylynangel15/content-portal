<?php

namespace App\Features\Publications\Requests\PublicationVersions;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Rules\ValidatePublicationNumberChange;
use App\Features\Publications\Rules\UniquePublicationRevisionRule;
use App\Features\Renditions\Enums\RenditionTypeEnum;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use App\Rules\BooleanRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class NewVersionStoreRequest extends FormRequest
{
    use HasValidationError;
    use HandleValueValidation;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('publication'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $publication = $this->route('publication');

        return [
            // publication columns
            'publication_no' => [
                'required', 
                'string', 
                'max:255',
                new ValidatePublicationNumberChange($publication)
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            // 'type' => ['required', 'in:' . PublicationTypeEnum::forInValidation()],
            'link' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:' . PublicationStatusEnum::forInValidation()],

            // version and rendition columns
            'rendition_type' => ['required', 'in:' . RenditionTypeEnum::forInValidation()],

            // version columns
            'revision' => ['required', 'string', 'max:255', new UniquePublicationRevisionRule],
            'applicable_config_no' => ['nullable', 'string', 'max:255'],
            'issue_at' => ['nullable', 'date', 'max:255'],
            'release_date' => ['nullable', 'date'],
            'new_badge' => [
                'nullable',
                new BooleanRule,
            ],

            // parser/package columns
            'file_name' => ['required', 'string'],
            'file_path' => ['required', 'string'], 

            // relationships
            'watermark_id' => ['nullable', 'uuid', 'exists:watermarks,id'],
            'doc_type_id' => ['nullable', 'max:255', 'exists:doc_types,id'],
            'collection_ids' => 'nullable|array',
            'collection_ids.*' => 'string|exists:collections,id',
            'associated_publication_ids' => 'nullable|array',
            'associated_publication_ids.*' => 'string|exists:publications,id',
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
