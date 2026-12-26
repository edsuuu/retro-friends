<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Log in')]
final class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * Não usa Auth::attempt: ele abriria a sessão antes do código de quem tem dois fatores.
     *
     * @throws ValidationException
     */
    public function login(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email:rfc'.(app()->runningUnitTests() ? '' : ',dns')],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'login|'.Str::transliterate(Str::lower($this->email)).'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($throttleKey)]),
            ]);
        }

        $valid = Auth::validate(['email' => $this->email, 'password' => $this->password]);
        $user = Auth::getLastAttempted();

        if (! $valid || ! $user instanceof User) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->forget('auth_method');

        if ($user->hasEnabledTwoFactorAuthentication()) {
            session()->put(['login.id' => $user->id, 'login.remember' => $this->remember]);
            $this->redirectRoute('two-factor.login');

            return;
        }

        Auth::login($user, $this->remember);

        $this->redirectIntended(default: route('dashboard', absolute: false));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
