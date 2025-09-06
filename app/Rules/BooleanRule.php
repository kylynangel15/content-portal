<?php

namespace App\Rules;

use App\Helpers\ConvertHelper;
use App\Helpers\IdentifierHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BooleanRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (IdentifierHelper::isBoolean($value)) {
            return;
        }

        $fieldName = ConvertHelper::convertToStrDelimiter($attribute, '_', ' ');
        $fail("The {$fieldName} field must be a valid boolean.");
        return;
    
    }
}
