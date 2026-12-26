<?php

declare(strict_types=1);

use App\Models\User;
use Spatie\Permission\Models\Role;

test('admin can access filament panel', function (): void {
    Role::findOrCreate('Administrador');
    $admin = User::factory()->create();
    $admin->assignRole('Administrador');

    $this->actingAs($admin)->get('/admin')->assertOk();
});

test('regular user cannot access filament panel', function (): void {
    Role::findOrCreate('Cliente');
    $user = User::factory()->create();
    $user->assignRole('Cliente');

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

test('o painel do administrador usa a mesma entrada do site', function (): void {
    $this->get('/admin')->assertRedirect(url('/admin/login'));
    $this->get('/admin/login')->assertRedirect(route('login'));
});
