<?php

declare(strict_types=1);

use App\Livewire\Auth\Login;
use App\Livewire\Auth\TwoFactorChallenge;
use App\Models\User;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Features;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;
use Livewire\Livewire;
use PragmaRX\Google2FA\Google2FA;

// O Livewire::test chama a ação sem o middleware de sessão, que no navegador sempre roda.
beforeEach(function (): void {
    app()->resolving(TwoFactorLoginRequest::class, fn (TwoFactorLoginRequest $request) => $request->setLaravelSession(session()->driver()));
});

test('login screen can be rendered', function (): void {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function (): void {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can not authenticate with invalid password', function (): void {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('email');

    $this->assertGuest();
});

test('users with two factor enabled are redirected to two factor challenge', function (): void {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});

test('o formulário de entrada leva ao painel quem não tem dois fatores', function (): void {
    $user = User::factory()->create();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('conta com dois fatores só entra depois do código', function (): void {
    $user = User::factory()->create();
    resolve(EnableTwoFactorAuthentication::class)($user);
    $user->forceFill(['two_factor_confirmed_at' => now()])->save();

    Livewire::test(Login::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->set('remember', true)
        ->call('login')
        ->assertRedirect(route('two-factor.login'));

    $this->assertGuest();
    $this->get(route('two-factor.login'))->assertOk();
    $this->get(route('dashboard'))->assertRedirect(route('login'));

    Livewire::test(TwoFactorChallenge::class)
        ->set('code', resolve(Google2FA::class)->getCurrentOtp(decrypt($user->two_factor_secret)))
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('a sexta tentativa de senha espera um minuto, mesmo com a senha certa', function (): void {
    $user = User::factory()->create();
    $component = Livewire::test(Login::class)->set('email', $user->email)->set('password', 'errada');

    foreach (range(1, 5) as $attempt) {
        $component->call('login')->assertSee(__('auth.failed'));
    }

    $component->set('email', mb_strtoupper($user->email))
        ->set('password', 'password')
        ->call('login')
        ->assertHasErrors('email')
        ->assertDontSee(__('auth.failed'));

    $this->assertGuest();

    $this->travel(61)->seconds();
    $component->set('email', $user->email)->call('login')->assertHasNoErrors();
    $this->assertAuthenticatedAs($user);
});

test('o sexto código de dois fatores espera um minuto, mesmo certo', function (): void {
    $user = User::factory()->withTwoFactor()->create();
    $this->withSession(['login.id' => $user->id])->get(route('two-factor.login'))->assertOk();

    $component = Livewire::test(TwoFactorChallenge::class)->set('recovery_code', 'errado');

    foreach (range(1, 5) as $attempt) {
        $component->call('login')->assertSee('Código de recuperação inválido.');
    }

    $component->set('recovery_code', 'recovery-code-1')->call('login')->assertHasErrors('recovery_code');
    $this->assertGuest();

    $this->travel(61)->seconds();
    $component->call('login')->assertHasNoErrors();
    $this->assertAuthenticatedAs($user);
});
