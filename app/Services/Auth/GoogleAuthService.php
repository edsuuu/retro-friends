<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Spatie\Permission\Models\Role;

final class GoogleAuthService
{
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
            'password' => Hash::make(Str::password(32)),
            'google_id' => $googleUser->getId(),
            'avatar_url' => $googleUser->getAvatar(),
        ]);

        Role::findOrCreate('Cliente');
        $user->assignRole('Cliente');

        return $user;
    }
}
