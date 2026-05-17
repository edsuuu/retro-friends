<?php

declare(strict_types=1);

use App\Concerns\AuthenticationMethod;

if (! function_exists('auth_method')) {
    function auth_method(): ?string
    {
        return AuthenticationMethod::get();
    }
}

if (! function_exists('is_google_auth')) {
    function is_google_auth(): bool
    {
        return AuthenticationMethod::isGoogle();
    }
}

if (! function_exists('is_password_auth')) {
    function is_password_auth(): bool
    {
        return AuthenticationMethod::isPassword();
    }
}
