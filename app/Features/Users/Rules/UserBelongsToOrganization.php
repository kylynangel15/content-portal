<?php

namespace App\Features\Users\Rules;

use App\Features\Organizations\Models\Organization;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UserBelongsToOrganization implements ValidationRule
{
    public function __construct(
        private readonly string $organizationId
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = Organization::where('id', $this->organizationId)
            ->whereHas('users', function ($query) use ($value) {
                $query->where('users.id', $value);
            })
            ->exists();

        if (! $exists) {
            $fail("The selected user ($value) does not belong to the organization.");
        }
    }
}
