<?php

namespace App\Features\Watermarks\Enums;

enum FontSizeEnum: string
{
    case Small = 'sm';
    case Medium = 'md';
    case Large = 'lg';
    case ExtraLarge = 'xl';

    /**
     * Get the integer value for the font size
     */
    public function getValue(): int
    {
        return match($this) {
            self::Small => 90,
            self::Medium => 130,
            self::Large => 180,
            self::ExtraLarge => 220,
        };
    }

    /**
     * Get all valid string values for validation
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get values formatted for Laravel validation rules
     */
    public static function forInValidation(): string
    {
        return implode(',', self::values());
    }

    /**
     * Convert string value to integer
     */
    public static function toInteger(string $size): int
    {
        return self::from($size)->getValue();
    }

    /**
     * Convert integer value to string (if it matches a preset)
     */
    public static function fromInteger(int $size): ?self
    {
        return match($size) {
            90 => self::Small,
            130 => self::Medium,
            180 => self::Large,
            220 => self::ExtraLarge,
            default => null,
        };
    }

    /**
     * Check if a string value is valid
     */
    public static function isValid(string $value): bool
    {
        return in_array($value, self::values());
    }

    /**
     * Get the default font size
     */
    public static function default(): self
    {
        return self::Medium;
    }
}
