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

if (! function_exists('upload_max_kilobytes')) {
    /**
     * Teto de upload em KB: o menor entre o que o produto promete e o que o PHP aceita.
     */
    function upload_max_kilobytes(): int
    {
        $value = config('uploads.max_kilobytes');

        return is_numeric($value) ? (int) $value : 10240;
    }
}
