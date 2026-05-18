<?php

declare(strict_types=1);

use App\Livewire\Settings\BrowserSessions;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

test('profile page shows active browser sessions', function (): void {
    config(['session.driver' => 'database']);

    $user = User::factory()->create();

    DB::table('sessions')->insert([
        'id' => 'profile-session',
        'user_id' => $user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => browserSessionsChromeUserAgent(),
        'payload' => '',
        'last_activity' => now()->timestamp,
    ]);

    $this->actingAs($user)
        ->get('/configuracoes/perfil')
        ->assertOk()
        ->assertSee('Sessões ativas')
        ->assertSee('Chrome')
        ->assertSee('127.0.0.1');
});

test('user can revoke other browser sessions', function (): void {
    config(['session.driver' => 'database']);

    $user = User::factory()->create([
        'password_set_manually' => true,
    ]);

    $component = Livewire::actingAs($user)->test(BrowserSessions::class);
    $currentSessionId = session()->getId();

    DB::table('sessions')->insert([
        [
            'id' => $currentSessionId,
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => browserSessionsChromeUserAgent(),
            'payload' => '',
            'last_activity' => now()->timestamp,
        ],
        [
            'id' => 'other-session',
            'user_id' => $user->id,
            'ip_address' => '192.168.0.10',
            'user_agent' => browserSessionsFirefoxUserAgent(),
            'payload' => '',
            'last_activity' => now()->subMinute()->timestamp,
        ],
    ]);

    $component
        ->set('password', 'password')
        ->call('logoutOtherBrowserSessions')
        ->assertHasNoErrors();

    expect(DB::table('sessions')->where('id', $currentSessionId)->exists())->toBeTrue()
        ->and(DB::table('sessions')->where('id', 'other-session')->exists())->toBeFalse();
});

test('current password is required to revoke sessions when user has password', function (): void {
    config(['session.driver' => 'database']);

    $user = User::factory()->create([
        'password_set_manually' => true,
    ]);

    DB::table('sessions')->insert([
        'id' => 'other-session',
        'user_id' => $user->id,
        'ip_address' => '192.168.0.10',
        'user_agent' => browserSessionsFirefoxUserAgent(),
        'payload' => '',
        'last_activity' => now()->subMinute()->timestamp,
    ]);

    Livewire::actingAs($user)
        ->test(BrowserSessions::class)
        ->set('password', 'wrong-password')
        ->call('logoutOtherBrowserSessions')
        ->assertHasErrors(['password']);

    expect(DB::table('sessions')->where('id', 'other-session')->exists())->toBeTrue();
});

function browserSessionsChromeUserAgent(): string
{
    return 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36';
}

function browserSessionsFirefoxUserAgent(): string
{
    return 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:126.0) Gecko/20100101 Firefox/126.0';
}
