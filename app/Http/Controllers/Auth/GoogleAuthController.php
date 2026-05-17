<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;

final class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $provider = $this->provider();

        /** @var RedirectResponse $redirect */
        $redirect = $provider->redirectUrl(route('auth.google.callback'))->redirect();

        return $redirect;
    }

    public function callback(GoogleAuthService $service): RedirectResponse
    {
        $googleUser = $this->provider()
            ->redirectUrl(route('auth.google.callback'))
            ->stateless()
            ->user();

        $user = $service->findOrCreate($googleUser);

        Auth::login($user, remember: true);
        session()->put('auth_method', 'google');

        return redirect()->intended(route('dashboard'));
    }

    private function provider(): GoogleProvider
    {
        /** @var GoogleProvider $provider */
        $provider = Socialite::driver('google');

        return $provider;
    }
}
