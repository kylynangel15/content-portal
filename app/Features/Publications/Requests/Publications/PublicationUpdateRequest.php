<?php

namespace App\Features\Publications\Requests\Publications;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Renditions\Enums\RenditionTypeEnum;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use App\Rules\BooleanRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PublicationUpdateRequest extends FormRequest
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
        return [
            'publication_no' => [
                'required', 
                'string', 
                'max:255',
                // no need for unique validator since we do not allow the publication_no to be updated anyway
                // Rule::unique('publications')->ignore($publication),
            ],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'watermark_id' => ['nullable', 'uuid', 'exists:watermarks,id'],
            'revision' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'doc_type_id' => ['nullable', 'max:255', 'exists:doc_types,id'],
            'applicable_config_no' => ['nullable', 'string', 'max:255'],
            'issue_at' => ['nullable', 'date', 'max:255'],
            'release_date' => ['nullable', 'date'],
            'rendition_type' => ['sometimes', 'in:' . RenditionTypeEnum::forInValidation()],
            'file_name' => ['sometimes', 'string'],
            'file_path' => ['sometimes', 'string'], 
            'new_badge' => [
                'nullable',
                new BooleanRule,
            ],
            'collection_ids' => 'nullable|array',
            'collection_ids.*' => 'string|exists:collections,id',
            'associated_publication_ids' => 'nullable|array',
            'associated_publication_ids.*' => 'string|exists:publications,id',
            'status' => ['sometimes', 'in:' . PublicationStatusEnum::forInValidation()],
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $publication = $this->publication;

            if (! $publication) {
                $validator->errors()->add('publication_no', __('exceptions.publications.not-found'));
                return; // Stop further checks
            }

            if ($this->input('publication_no') && $this->input('publication_no') !== $publication->publication_no) {
                $validator->errors()->add('publication_no', __('exceptions.publications.update-number-forbidden'));
            }
        });
    }
}
