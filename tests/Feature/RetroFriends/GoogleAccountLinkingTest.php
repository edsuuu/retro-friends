<?php

declare(strict_types=1);

use App\Livewire\Settings\Profile;
use App\Models\User;
use App\Services\Auth\GoogleAuthService;
use Livewire\Livewire;
use Mockery\MockInterface;

function googleUser(string $id = 'google-123', string $email = 'ana@example.com'): MockInterface
{
    $googleUser = Mockery::mock(Laravel\Socialite\Contracts\User::class);
    $googleUser->shouldReceive('getId')->andReturn($id);
    $googleUser->shouldReceive('getEmail')->andReturn($email);
    $googleUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');
    $googleUser->shouldReceive('getName')->andReturn('Ana Silva');

    return $googleUser;
}

test('an authenticated user links their google account', function (): void {
    $user = User::factory()->create(['google_id' => null]);

    $linked = resolve(GoogleAuthService::class)->link($user, googleUser());

    expect($linked)->toBeTrue()
        ->and($user->fresh()->google_id)->toBe('google-123');
});

test('linking is refused when the google account belongs to someone else', function (): void {
    User::factory()->create(['google_id' => 'google-123']);
    $user = User::factory()->create(['google_id' => null]);

    $linked = resolve(GoogleAuthService::class)->link($user, googleUser());

    expect($linked)->toBeFalse()
        ->and($user->fresh()->google_id)->toBeNull();
});

test('a user with their own password can unlink google', function (): void {
    $user = User::factory()->create([
        'google_id' => 'google-123',
        'password_set_manually' => true,
    ]);

    Livewire::actingAs($user)->test(Profile::class)
        ->assertSet('name', $user->name)
        ->call('unlinkGoogle');

    expect($user->fresh()->google_id)->toBeNull();
});

test('a google-only user cannot unlink and lock themselves out', function (): void {
    $user = User::factory()->create([
        'google_id' => 'google-123',
        'password_set_manually' => false,
    ]);

    Livewire::actingAs($user)->test(Profile::class)->call('unlinkGoogle');

    expect($user->fresh()->google_id)->toBe('google-123');
});

test('registering with a password marks the account as having its own password', function (): void {
    $this->post(route('register.store'), [
        'name' => 'Ana Silva',
        'email' => 'ana@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors();

    expect(User::query()->where('email', 'ana@example.com')->sole()->password_set_manually)->toBeTrue();
});

test('a google-created account is not marked as having its own password', function (): void {
    $user = resolve(GoogleAuthService::class)->findOrCreate(googleUser('google-999', 'novo@example.com'));

    expect($user->password_set_manually)->toBeFalse();
});
