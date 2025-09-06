<?php

namespace App\Features\Collections\Rules;

use App\Features\Organizations\Models\Organization;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleBelongsToOrganization implements ValidationRule
{
    public function __construct(
        private readonly Organization $organization
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exists = Organization::where('id', $this->organization->id)
            ->whereHas('roles', function ($query) use ($value) {
                $query->where('roles.id', $value);
            })
            ->exists();

        if (! $exists) {
            $fail("The selected role ($value) does not belong to the organization.");
        }
    }
}
