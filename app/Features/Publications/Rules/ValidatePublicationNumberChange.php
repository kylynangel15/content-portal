<?php

namespace App\Features\Publications\Rules;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Models\Publication;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidatePublicationNumberChange implements ValidationRule
{
    public function __construct(
        private readonly Publication $publication
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->publication) {
            $fail(__('exceptions.publications.not-found'));
            return;
        }

        $currentNumber = $this->publication->publication_no;

        /** no changes */
        if ($value === $currentNumber) {
            return;
        }

        /** do no allow publication_no to be updated, if publication is published */
        if ($this->publication->status !== PublicationStatusEnum::Draft->value) {
            $fail(__('exceptions.publications.update-number-forbidden'));
            return;
        }

        /** if drafted, check if unique */
        if ($this->isDuplicateNumber($value)) {
            $fail(__('validation.unique', ['attribute' => 'publication number']));
        }
    }

    protected function isDuplicateNumber(mixed $value): bool
    {
        return Publication::where('publication_no', $value)
            ->where('id', '!=', $this->publication->id)
            ->exists();
    }
}
