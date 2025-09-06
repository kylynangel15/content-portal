<?php

namespace App\Features\Watermarks\Requests\Watermarks;

use App\Features\Watermarks\Enums\WatermarkTypeEnum;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Rules\FontSizeRule;
use App\Features\Watermarks\Transformers\FontSizeTransformer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class WatermarkStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Watermark::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string',
            'type' => 'required|string|in:' . WatermarkTypeEnum::forInValidation(),
            'value' => [
                'nullable',
                'required_if:type,' . WatermarkTypeEnum::Text->value,
                'string'
            ],
            'image' => [
                'nullable',
                'required_if:type,' . WatermarkTypeEnum::Image->value, 
                'file',
                'image',
                'max:5120'
            ],
            'publication_ids' => 'nullable|array|min:1',
            'publication_ids.*' => 'string|exists:publications,id',
            'font_size' => ['nullable', new FontSizeRule],
            'color' => [
                'nullable',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'
            ],
            'opacity' => 'nullable|numeric|min:0|max:1',
            'rotate' => 'nullable|integer|min:0|max:360',
        ];

        return $rules;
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
    }
}
