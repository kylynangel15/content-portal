<?php

namespace App\Features\Versions\Requests;

use App\Features\Versions\Enums\VersionTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class VersionUpdateRequest extends FormRequest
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
        return [
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:' . VersionTypeEnum::forInValidation(),
            'version_meta' => 'nullable|array',
            'version_meta.revision' => 'nullable|string',
            'version_meta.applicable_config_no' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'issue_at' => 'nullable|date',
            'approved' => 'nullable|boolean',
            'archived' => 'nullable|boolean',
            'is_current' => 'nullable|boolean',
            'new_badge' => 'nullable|boolean',
            'is_parsed' => 'nullable|boolean',
            'approved_by' => 'nullable|exists:users,id',
        ];
    }
}
