<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use App\Notifications\AccountCreated;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Spatie\Permission\Models\Role;

final class GoogleAuthService
{
    /**
     * Vincula uma conta Google a um usuário já autenticado.
     *
     * Retorna false quando a conta Google já pertence a outro usuário — vincular assim
     * daria a dois logins o mesmo caminho de entrada.
     */
    public function link(User $user, SocialiteUser $googleUser): bool
    {
        $taken = User::query()
            ->where('google_id', $googleUser->getId())
            ->whereKeyNot($user->getKey())
            ->exists();

        if ($taken) {
            return false;
        }

        $user->forceFill([
            'google_id' => $googleUser->getId(),
            'avatar_url' => $googleUser->getAvatar(),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return true;
    }

    public function unlink(User $user): void
    {
        $user->forceFill([
            'google_id' => null,
            'avatar_url' => null,
        ])->save();
    }

    public function findOrCreate(SocialiteUser $googleUser): User
    {
        $email = $googleUser->getEmail();

        abort_if(blank($email), 422, 'A conta Google não retornou um e-mail válido.');

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user instanceof User) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar_url' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);

            return $user->refresh();
        }

        $user = User::query()->create([
            'name' => $googleUser->getName() ?: Str::before($email, '@'),
            'email' => $email,
            'email_verified_at' => now(),
            // Senha aleatória que o usuário nunca vê: a entrada dele é o Google.
            'password' => Hash::make(Str::password(32)),
            'password_set_manually' => false,
            'google_id' => $googleUser->getId(),
            'avatar_url' => $googleUser->getAvatar(),
        ]);

        Role::findOrCreate('Cliente');
        $user->assignRole('Cliente');

        $user->notify(new AccountCreated);

        return $user;
    }
}
