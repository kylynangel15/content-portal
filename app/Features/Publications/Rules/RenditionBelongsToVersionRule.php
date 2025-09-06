<?php

namespace App\Features\Publications\Rules;

use App\Features\Renditions\Models\Rendition;
use App\Helpers\ConvertHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RenditionBelongsToVersionRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return; // nullable
        }

        $publication = request()->route('publication');
        
        if (!$publication) {
            $fail(__('publications.validation.publication_context_required_rendition'));
            return;
        }

        $versionId = request()->input('filters.version_id');
        
        $query = Rendition::where('id', $value)
            ->whereHas('version', function($q) use ($publication) {
                $q->where('publication_id', $publication->id);
            });
            
        // If version_id is specified, ensure rendition belongs to that specific version
        if ($versionId) {
            $query->where('version_id', $versionId);
        }
        
        if (!$query->exists()) {
            $fieldName = ConvertHelper::convertToStrDelimiter($attribute, '_', ' ');
            if ($versionId) {
                $fail(__('publications.validation.rendition_belongs_to_version', ['attribute' => $fieldName]));
            } else {
                $fail(__('publications.validation.rendition_belongs_to_publication', ['attribute' => $fieldName]));
            }
        }
    }
}
