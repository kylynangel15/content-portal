<?php

namespace App\Features\Users\Helpers;

use Illuminate\Support\Str;

class PasswordGenerator
{
    /**
     * Generate a random password.
     *
     * @param int $length
     * @return string
     */
    public static function generate($length = 12)
    {
        return Str::random($length);
    }

    /**
     * Generate a stronger password with special characters.
     *
     * @param int $length
     * @return string
     */
    public static function generateStrong($length = 12)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
        return substr(str_shuffle($characters), 0, $length);
    }
}
