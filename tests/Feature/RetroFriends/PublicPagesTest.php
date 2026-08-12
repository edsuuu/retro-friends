<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;

test('landing page loads for guests', function (): void {
    $this->get(route('home'))->assertOk()->assertSee('Guarde momentos especiais');
});

test('active public page resolves by slug', function (): void {
    $site = CoupleSite::factory()->active()->create(['title' => 'Ana e Gabriel']);

    $this->get(route('public-sites.show', [$site->user->external_id, $site->slug]))
        ->assertOk()
        ->assertSee('Ana e Gabriel');
});

test('draft public page is not visible', function (): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::Draft]);

    $this->get(route('public-sites.show', [$site->user->external_id, $site->slug]))->assertNotFound();
});

test('public birthday page uses the birthday template', function (): void {
    $site = CoupleSite::factory()->active()->create([
        'type' => CoupleSiteType::Birthday,
        'title' => 'Parabéns, Julia',
    ]);

    $this->get(route('public-sites.show', [$site->user->external_id, $site->slug]))
        ->assertOk()
        ->assertSee('aniversário')
        ->assertDontSee('Nosso caminho');
});

test('couple site type list does not expose other', function (): void {
    expect(array_map(
        static fn (CoupleSiteType $type): string => $type->value,
        CoupleSiteType::cases(),
    ))->not->toContain('other');
});

test('landing page shows the navbar', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Exemplos')
        ->assertSee('Planos');
});
