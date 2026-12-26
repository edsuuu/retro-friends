<?php

declare(strict_types=1);

use App\Models\Plan;

test('a landing renderiza com os planos e a vitrine vindos do back', function (): void {
    Plan::query()->create([
        'name' => 'Essencial', 'price_cents' => 2490, 'duration_days' => 365,
        'photo_limit' => 5, 'features' => [], 'is_active' => true,
    ]);
    Plan::query()->create([
        'name' => 'Completo', 'price_cents' => 4490, 'duration_days' => 1095,
        'photo_limit' => 10, 'features' => [], 'is_active' => true, 'highlight' => true,
    ]);
    Plan::query()->create([
        'name' => 'Inativo', 'price_cents' => 100, 'duration_days' => 30,
        'photo_limit' => 1, 'features' => [], 'is_active' => false,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Essencial')
        ->assertSee('Recomendado')
        ->assertDontSee('Inativo')
        ->assertSee(route('templates.show', ['couple', 'polaroid']))
        ->assertDontSee('dias juntos')
        ->assertDontSee('MAIS ESCOLHIDO');
});
