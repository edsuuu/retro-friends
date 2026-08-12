<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

final class ResetUserPasswordService implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Depois do "esqueci minha senha" o usuário passa a saber a senha, mesmo que a conta
     * tenha nascido pelo Google — daí o password_set_manually virar true aqui.
     *
     * @param  array<string, string>  $input
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        $user->forceFill([
            'password' => Hash::make($input['password']),
            'password_set_manually' => true,
        ])->save();
    }
}
