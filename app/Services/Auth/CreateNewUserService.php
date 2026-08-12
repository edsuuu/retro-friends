<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Notifications\AccountCreated;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role;

final class CreateNewUserService implements CreatesNewUsers
{
    use PasswordValidationRules;
    use ProfileValidationRules;

    /**
     * password_set_manually marca que a senha é escolhida pelo usuário: sem isso a tela de
     * segurança trata a conta como "só Google" e deixa trocar a senha sem pedir a atual.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::query()->create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'password_set_manually' => true,
        ]);

        Role::findOrCreate('Cliente');
        $user->assignRole('Cliente');

        $user->notify(new AccountCreated);

        return $user;
    }
}
