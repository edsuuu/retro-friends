<?php

declare(strict_types=1);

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
