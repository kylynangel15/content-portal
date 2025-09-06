<?php

namespace App\Features\Watermarks\Requests\Watermarks;

use App\Constants\IndexRequestRules;
use App\Features\Watermarks\Models\Watermark;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class WatermarkIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('viewAny', Watermark::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indexRules = IndexRequestRules::RULES;

        return array_merge($indexRules, []);
    }
}
