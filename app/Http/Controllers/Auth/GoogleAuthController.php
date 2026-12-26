<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\GoogleAuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Throwable;

final class GoogleAuthController extends Controller
{
    /**
     * Chave de sessão que marca que o fluxo foi iniciado dentro de um popup (desktop).
     */
    private const string POPUP_SESSION_KEY = 'google_auth_popup';

    public function redirect(Request $request): RedirectResponse
    {
        if ($request->boolean('popup')) {
            $request->session()->put(self::POPUP_SESSION_KEY, true);
        } else {
            $request->session()->forget(self::POPUP_SESSION_KEY);
        }

        $provider = $this->provider();

        return $provider->redirectUrl(route('auth.google.callback'))->redirect();
    }

    /**
     * Usuário já autenticado não está entrando, está vinculando a conta.
     */
    public function callback(Request $request, GoogleAuthService $service): RedirectResponse|View
    {
        $popup = (bool) $request->session()->pull(self::POPUP_SESSION_KEY, false);

        if ($request->filled('error')) {
            return $this->failure($popup, __('Autenticação com o Google cancelada.'));
        }

        try {
            $googleUser = $this->provider()
                ->redirectUrl(route('auth.google.callback'))
                ->stateless()
                ->user();

            if (Auth::check()) {
                /** @var User $current */
                $current = Auth::user();

                return $service->link($current, $googleUser)
                    ? to_route('profile.edit')->with('status', __('Conta Google vinculada com sucesso.'))
                    : to_route('profile.edit')->with('google_error', __('Esta conta Google já está vinculada a outro usuário.'));
            }

            $user = $service->findOrCreate($googleUser);
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao autenticar com o Google', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'popup' => $popup,
            ]);

            return $this->failure($popup, __('Não foi possível entrar com o Google. Tente novamente.'));
        }

        $request->session()->put('auth_method', 'google');

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put(['login.id' => $user->id, 'login.remember' => true]);
            $target = route('two-factor.login');
        } else {
            Auth::login($user, remember: true);
            $target = redirect()->intended(route('dashboard'))->getTargetUrl();
        }

        if ($popup) {
            return view('auth.google-popup-callback', [
                'payload' => [
                    'source' => 'retro-google-auth',
                    'status' => 'success',
                    'redirect' => $target,
                    'message' => null,
                ],
            ]);
        }

        return redirect()->to($target);
    }

    private function failure(bool $popup, string $message): RedirectResponse|View
    {
        if ($popup) {
            return view('auth.google-popup-callback', [
                'payload' => [
                    'source' => 'retro-google-auth',
                    'status' => 'error',
                    'redirect' => null,
                    'message' => $message,
                ],
            ]);
        }

        return to_route('login')->with('google_error', $message);
    }

    private function provider(): GoogleProvider
    {
        /** @var GoogleProvider $provider */
        $provider = Socialite::driver('google');

        return $provider;
    }
}
