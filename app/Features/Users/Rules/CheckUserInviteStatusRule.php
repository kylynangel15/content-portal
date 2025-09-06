<?php

namespace App\Features\Users\Rules;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckUserInviteStatusRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = User::findOrFail($value);

        if ($user->status !== UserStatus::INVITE_NOT_SENT->value) {
            $fail('The :attribute has already been invited.');
        }
    }
}
