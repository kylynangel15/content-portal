<?php

namespace App\Features\Watermarks\Transformers;

use App\Features\Watermarks\Enums\FontSizeEnum;

class FontSizeTransformer
{
    /**
     * Transform font size input to integer for database storage
     */
    public static function transform(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }

        // If it's already an integer, return as is
        if (is_numeric($value)) {
            return (int) $value;
        }

        // If it's a string, convert using enum
        if (is_string($value) && FontSizeEnum::isValid($value)) {
            return FontSizeEnum::toInteger($value);
        }

        // Return null for invalid values (validation should catch this)
        return null;
    }

    /**
     * Transform integer font size to string representation if it matches a preset
     */
    public static function toStringRepresentation(?int $value): ?string
    {
        if ($value === null) {
            return null;
        }
        
        $enum = FontSizeEnum::fromInteger($value);
        return $enum?->value;
    }

    /**
     * Get the default font size as integer
     */
    public static function getDefault(): int
    {
        return FontSizeEnum::default()->getValue();
    }
}
