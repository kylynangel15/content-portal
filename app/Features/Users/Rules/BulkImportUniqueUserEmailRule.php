<?php

namespace App\Features\Users\Rules;

use App\Features\Users\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Request;

class BulkImportUniqueUserEmailRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $shouldUpdate = Request::boolean('should_update_existing');

        $existingUser = User::withTrashed()->where('email', $value)->first();

        /**
         * if not updating, just ignore creation if user already exists, proceed with import
         * Reference: https://app.clickup.com/t/86czgfahq
         */
        /** email should be unique when storing new users */
        // if (! $shouldUpdate && $existingUser) {
        //     $fail('The :attribute has already been taken.');
        // }

        /** if should_update_existing is set, but a soft deleted user already has the same email */
        if ($shouldUpdate && $existingUser && $existingUser->trashed()) {
            $fail('The :attribute belongs to an archived user.');
        }
    }
}
