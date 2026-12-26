<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\User as GoogleUser;

beforeEach(function (): void {
    config()->set('services.google', [
        'client_id' => 'client-id',
        'client_secret' => 'client-secret',
        'redirect' => null,
    ]);
});

it('marca a sessão quando o fluxo começa dentro do popup', function (): void {
    $response = $this->get(route('auth.google.redirect', ['popup' => 1]));

    $response->assertRedirectContains('accounts.google.com');
    $response->assertSessionHas('google_auth_popup', true);
});

it('não marca a sessão no fluxo de redirecionamento', function (): void {
    $response = $this->get(route('auth.google.redirect'));

    $response->assertRedirectContains('accounts.google.com');
    $response->assertSessionMissing('google_auth_popup');
});

it('responde com a página de postMessage quando o popup falha', function (): void {
    $response = $this->withSession(['google_auth_popup' => true])
        ->get(route('auth.google.callback', ['error' => 'access_denied']));

    $response->assertOk();
    $response->assertViewIs('auth.google-popup-callback');
    $response->assertSee('retro-google-auth', escape: false);
    $response->assertSessionMissing('google_auth_popup');
});

it('volta para o login com mensagem quando o redirecionamento falha', function (): void {
    $response = $this->get(route('auth.google.callback', ['error' => 'access_denied']));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('google_error');
});

it('pede o código de quem tem dois fatores também na entrada com o Google', function (bool $popup): void {
    $user = User::factory()->withTwoFactor()->create(['google_id' => 'google-123']);
    $provider = Mockery::mock(GoogleProvider::class);
    $provider->shouldReceive('redirectUrl', 'stateless')->andReturnSelf();
    $provider->shouldReceive('user')->andReturn((new GoogleUser)->map(['id' => 'google-123', 'email' => $user->email]));
    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    $response = $this->withSession(['google_auth_popup' => $popup])->get(route('auth.google.callback'));

    $popup
        ? $response->assertViewHas('payload.redirect', route('two-factor.login'))
        : $response->assertRedirect(route('two-factor.login'));
    $response->assertSessionHas('login.id', $user->id);
    $this->assertGuest();
})->with([true, false]);
