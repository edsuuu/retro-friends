<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Throwable;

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
        try {
            $googleUser = $this->provider()
                ->redirectUrl(route('auth.google.callback'))
                ->stateless()
                ->user();

            $user = $service->findOrCreate($googleUser);
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao autenticar com o Google', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
            ]);

            return to_route('login')->withErrors([
                'email' => 'Não foi possível entrar com o Google. Tente novamente ou use e-mail e senha.',
            ]);
        }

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
