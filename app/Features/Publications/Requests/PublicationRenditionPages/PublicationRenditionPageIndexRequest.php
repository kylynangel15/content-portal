<?php

namespace App\Features\Publications\Requests\PublicationRenditionPages;

use App\Constants\IndexRequestRules;
use App\Features\Publications\Rules\RenditionBelongsToVersionRule;
use App\Features\Publications\Rules\VersionBelongsToPublicationRule;
use Illuminate\Foundation\Http\FormRequest;

class PublicationRenditionPageIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $baseRules = IndexRequestRules::RULES;
        
        $baseRules['filters.version_id'] = [
            'nullable',
            'string',
            new VersionBelongsToPublicationRule()
        ];
        
        $baseRules['filters.rendition_id'] = [
            'nullable', 
            'string',
            new RenditionBelongsToVersionRule()
        ];
        
        return $baseRules;
    }
}
