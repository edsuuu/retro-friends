<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Models\UserIpLog;
use App\Notifications\AccountCreated;
use App\Notifications\NewLoginDetected;
use App\Notifications\PurchaseCompleted;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

test('account created e-mail renders with the dashboard link', function (): void {
    $user = User::factory()->create(['name' => 'Ana Silva']);

    $html = (string) (new AccountCreated)->toMail($user)->render();

    expect($html)
        ->toContain('Ana Silva')
        ->toContain(route('dashboard'))
        ->toContain('<table');
});

test('new login e-mail lists the access details', function (): void {
    $user = User::factory()->create();
    $log = UserIpLog::factory()->for($user)->create([
        'ip' => '203.0.113.7',
        'browser' => 'Chrome',
        'platform' => 'Windows',
    ]);

    $html = (string) new NewLoginDetected($log)->toMail($user)->render();

    expect($html)
        ->toContain('203.0.113.7')
        ->toContain('Chrome')
        ->toContain('Windows')
        ->toContain(route('security.edit'));
});

test('purchase e-mail carries the ready public link', function (): void {
    $user = User::factory()->create();
    $plan = Plan::factory()->create(['name' => 'Premium']);
    $site = CoupleSite::factory()->for($user)->create([
        'status' => CoupleSiteStatus::Active,
        'slug' => 'ana-e-joao',
        'public_url' => url('/p/ana-e-joao'),
    ]);
    $payment = Payment::factory()->create([
        'user_id' => $user->id,
        'couple_site_id' => $site->id,
        'plan_id' => $plan->id,
        'amount_cents' => 4990,
        'paid_at' => now(),
    ]);

    $html = (string) new PurchaseCompleted($payment)->toMail($user)->render();

    expect($html)
        ->toContain(url('/p/ana-e-joao'))
        ->toContain('Premium')
        ->toContain('R$ 49,90');
});

test('o e-mail de senha nova usa o layout do site e leva o link com o e-mail da conta', function (): void {
    $user = User::factory()->create(['email' => 'ana@example.com']);
    $mail = new ResetPassword('codigo-do-link')->toMail($user);

    expect($mail->subject)->toBe('Crie uma senha nova')
        ->and((string) $mail->render())
        ->toContain(e(route('password.reset', ['token' => 'codigo-do-link', 'email' => 'ana@example.com'])))
        ->toContain('60 minutos')
        ->toContain('#b3361a');
});

test('registering a user sends the account created e-mail', function (): void {
    Notification::fake();

    $this->post(route('register.store'), [
        'name' => 'Ana Silva',
        'email' => 'ana@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors();

    Notification::assertSentTo(User::query()->where('email', 'ana@example.com')->sole(), AccountCreated::class);
});

test('the new login alert only fires from an unseen ip', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    // Primeiro login: registra o IP e não avisa.
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect();
    $this->assertAuthenticatedAs($user);
    Notification::assertNothingSentTo($user);

    // Mesmo IP de novo: continua em silêncio.
    auth()->logout();
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    Notification::assertNothingSentTo($user);

    // IP inédito: aí sim avisa.
    auth()->logout();
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
        ->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

    Notification::assertSentTo($user, NewLoginDetected::class);
});

test('ip conhecido volta a alertar depois da janela de silêncio', function (): void {
    Notification::fake();
    config(['security.new_login_alert_days' => 30]);

    $user = User::factory()->create();

    // Dois IPs para o usuário sair do caso "primeiro login de todos".
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    auth()->logout();
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
        ->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    auth()->logout();

    // O IP conhecido some por mais tempo que a janela.
    UserIpLog::query()->where('user_id', $user->id)->where('ip', '127.0.0.1')
        ->update(['last_seen_at' => now()->subDays(31)]);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

    Notification::assertSentTo($user, NewLoginDetected::class);
});
