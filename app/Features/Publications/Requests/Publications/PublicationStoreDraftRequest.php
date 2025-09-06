<?php

namespace App\Features\Publications\Requests\Publications;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Watermarks\Enums\WatermarkTypeEnum;
use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Shakewellagency\ContentPortalPdfParser\Enums\RenditionTypeEnum;

class PublicationStoreDraftRequest extends FormRequest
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
                'unique:publications,publication_no' 
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:' . PublicationTypeEnum::forInValidation()],
            'apply_watermark' => 'nullable|boolean',
            'watermark_name' => 'required_if:apply_watermark,true|string',
            'watermark_type' => 'required_if:apply_watermark,true|string|in:' . WatermarkTypeEnum::forInValidation(),
            'watermark_text' => [
                'nullable',
                'required_if:watermark_type,' . WatermarkTypeEnum::Text->value,
                'string'
            ],
            'watermark_image' => [
                'nullable',
                'required_if:watermark_type,' . WatermarkTypeEnum::Image->value, 
                'file',
                'image',
                'max:5120'
            ],
            'watermark_size' => 'nullable|integer|min:1|max:100',
            'watermark_color' => [
                'nullable',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
            'watermark_transparency' => 'nullable|numeric|min:0|max:1',
            'revision' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'doc_type_id' => ['nullable', 'max:255', 'exists:doc_types,id'],
            'applicable_config_no' => ['nullable', 'string', 'max:255'],
            'issue_at' => ['nullable', 'date', 'max:255'],
            'release_date' => ['nullable', 'date'],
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
        if (! $this->has('apply_watermark')) {
            $this->merge(['apply_watermark' => false]);
        }
    }
}
