<?php

namespace App\Features\Publications\Rules;

use App\Features\Versions\Models\Version;
use App\Helpers\ConvertHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class VersionBelongsToPublicationRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return; // nullable
        }

        $publication = request()->route('publication');
        
        if (!$publication) {
            $fail(__('publications.validation.publication_context_required_version'));
            return;
        }

        $versionExists = Version::where('id', $value)
            ->where('publication_id', $publication->id)
            ->exists();

        if (!$versionExists) {
            $fieldName = ConvertHelper::convertToStrDelimiter($attribute, '_', ' ');
            $fail(__('publications.validation.version_belongs_to_publication', ['attribute' => $fieldName]));
        }
    }
}
