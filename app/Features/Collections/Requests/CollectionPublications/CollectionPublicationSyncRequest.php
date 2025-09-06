<?php

namespace App\Features\Collections\Requests\CollectionPublications;

use Illuminate\Foundation\Http\FormRequest;

class CollectionPublicationSyncRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->isAnIntelsatAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'publication_ids' => 'required|array',
            'publication_ids.*' => 'string|exists:publications,id'
        ];
    }
}
