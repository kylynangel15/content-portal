<?php

namespace App\Features\Watermarks\Requests\WatermarkPublications;

use App\Http\Traits\Requests\HandleValueValidation;
use App\Http\Traits\Requests\HasValidationError;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class WatermarkPublicationToggleRequest extends FormRequest
{
    use HandleValueValidation, HasValidationError;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::user()->isAnIntelsatAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
