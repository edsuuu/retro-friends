<?php

declare(strict_types=1);

use App\Models\User;
use Spatie\Permission\Models\Role;

test('o design system abre sem conta fora de producao', function (): void {
    $this->get(route('design-system'))
        ->assertOk()
        ->assertSee('Papel e carimbo')
        // O trecho para copiar sai como texto, e o exemplo sai desenhado.
        ->assertSee('<x-ui.button>Criar página</x-ui.button>')
        ->assertDontSee('<x-ui.button>', false);
});

test('em producao o design system e so para administrador', function (): void {
    $client = User::factory()->create()->assignRole(Role::findOrCreate('Cliente'));
    $admin = User::factory()->create()->assignRole(Role::findOrCreate('Administrador'));

    app()->detectEnvironment(fn (): string => 'production');

    $this->get(route('design-system'))->assertForbidden();
    $this->actingAs($client)->get(route('design-system'))->assertForbidden();
    $this->actingAs($admin)->get(route('design-system'))->assertOk();
});
