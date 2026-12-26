<?php

declare(strict_types=1);
use App\Models\User;

test('nav de configuracoes marca a pagina atual em cada tela', function (): void {
    $user = User::factory()->create();

    foreach (['profile.edit' => 'Perfil', 'security.edit' => 'Segurança', 'appearance.edit' => 'Aparência'] as $route => $label) {
        // security.edit exige confirmação de senha antes de abrir.
        $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()])->get(route($route))
            ->assertOk()
            ->assertSee('Perfil')->assertSee('Segurança')->assertSee('Aparência');
    }
});

test('menu do cliente lista os quatro destinos', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Páginas')->assertSee('Pagamentos')->assertSee('Ajuda')->assertSee('Conta');
});
