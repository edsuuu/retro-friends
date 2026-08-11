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
            // Senha escolhida pelo usuário: a tela de segurança precisa exigir a atual
            // para trocá-la. Sem isso a conta é tratada como "só Google".
            'password_set_manually' => true,
        ]);

        Role::findOrCreate('Cliente');
        $user->assignRole('Cliente');

        $user->notify(new AccountCreated);

        return $user;
    }
}
