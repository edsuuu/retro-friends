<?php

declare(strict_types=1);

use App\Models\User;

test('guests are redirected to the login page', function (): void {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('nome curto não termina em preposição', function (string $name, string $short): void {
    expect(User::factory()->make(['name' => $name])->shortName())->toBe($short);
})->with([
    ['Cliente de Teste', 'Cliente'],
    ['Ana Lima Souza', 'Ana Lima'],
    ['Ana', 'Ana'],
]);
