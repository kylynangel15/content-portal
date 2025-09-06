<?php

namespace App\Features\Watermarks\Rules;

use App\Features\Watermarks\Enums\FontSizeEnum;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FontSizeRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Allow null values (for nullable fields)
        if ($value === null) {
            return;
        }

        // Check if it's a valid string size (s, m, lg, xl)
        if (is_string($value) && FontSizeEnum::isValid($value)) {
            return;
        }

        // Check if it's a valid integer size (1-200)
        if (is_numeric($value)) {
            $intValue = (int) $value;
            if ($intValue >= 1 && $intValue <= 500) {
                return;
            }
        }

        // If neither condition is met, fail validation
        $validStrings = implode(', ', FontSizeEnum::values());
        $fail("The {$attribute} must be one of: {$validStrings} or an integer between 1 and 100.");
    }
}
