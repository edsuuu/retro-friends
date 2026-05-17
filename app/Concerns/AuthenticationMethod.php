<?php

declare(strict_types=1);

namespace App\Concerns;

final class AuthenticationMethod
{
    public static function isGoogle(): bool
    {
        return session()->get('auth_method') === 'google';
    }

    public static function isPassword(): bool
    {
        return ! self::isGoogle();
    }

    public static function get(): ?string
    {
        $value = session()->get('auth_method');

        return is_string($value) ? $value : null;
    }
}
