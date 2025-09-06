<?php

namespace App\Features\Publications\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniquePublicationRevisionRule implements ValidationRule
{
    public function __construct(
        private bool $ignoreCurrentVersion = false
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $publication = request()->route('publication');

        if (! $publication) {
            $fail(__('exceptions.publications.not-found'));
            return;
        }

        $query = $publication
                    ->versions()
                    ->where('version_meta->revision', $value);

        if ($this->ignoreCurrentVersion) {
            $currentVersion = $publication->currentVersion;

            if (! $currentVersion) {
                $fail(__('exceptions.publications.versions.no-current-version'));
                return;
            }

            $query->where('id', '!=', $currentVersion->id);
        }

        if ($query->exists()) {
            $fail(__('exceptions.publications.versions.already-exists'));
        }
    }
}
