<?php

namespace App\Features\Watermarks\Requests\Watermarks;

use App\Features\Watermarks\Enums\WatermarkTypeEnum;
use App\Features\Watermarks\Rules\FontSizeRule;
use App\Features\Watermarks\Transformers\FontSizeTransformer;
use App\Rules\RequiredImageWhenImageType;
use App\Rules\RequiredWhenTextType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WatermarkUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('watermark'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string',
            'type' => [
                'sometimes',
                'string',
                'in:' . WatermarkTypeEnum::forInValidation(),
            ],
            'font_size' => ['sometimes', new FontSizeRule],

            'color' => [
                'sometimes',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
            'opacity' => ['sometimes', 'numeric', 'min:0', 'max:1'],
            'rotate' => ['sometimes', 'integer', 'min:0', 'max:360'],
            'value' => [
                'sometimes',
                'required_if:type,' . WatermarkTypeEnum::Text->value,
                'string'
            ],
            'image' => [
                'sometimes',
                'required_if:type,' . WatermarkTypeEnum::Image->value, 
                'file',
                'image',
                'max:5120'
            ],
            'publication_ids' => ['sometimes', 'array', 'min:1'],
            'publication_ids.*' => ['string', 'exists:publications,id'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('font_size')) {
            $this->merge([
                'font_size' => FontSizeTransformer::transform($this->input('font_size'))
            ]);
        }

        if (! $this->has('type')) {
            $this->merge(['type' => $this->watermark->type]);
        }
    }
}
