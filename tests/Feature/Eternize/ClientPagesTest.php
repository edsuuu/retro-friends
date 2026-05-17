<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Livewire\CoupleSites\CoupleSite;
use App\Models\CoupleSite as CoupleSiteModel;
use App\Models\Theme;
use App\Models\User;
use Livewire\Livewire;

test('user cannot edit another users page', function (): void {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($owner)->create();

    $this->actingAs($other)
        ->get(route('pages.edit', $site))
        ->assertNotFound();
});

test('create page livewire validates required fields', function (): void {
    Theme::factory()->create();

    $this->actingAs(User::factory()->create());

    Livewire::test(CoupleSite::class)
        ->call('save')
        ->assertHasErrors(['title' => 'required']);
});

test('create page trims message before saving', function (): void {
    $theme = Theme::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(CoupleSite::class)
        ->set('type', CoupleSiteType::Couple->value)
        ->set('title', 'Nossa história')
        ->set('people_names', 'Ana, Gabriel')
        ->set('main_date', '2026-05-17')
        ->set('message', '   Mensagem com espaços   ')
        ->set('theme_id', $theme->id)
        ->set('music_url', 'https://example.com/music')
        ->set('slug', 'nossa-historia')
        ->call('save');

    $this->assertDatabaseHas('couple_sites', [
        'user_id' => $user->id,
        'theme_id' => $theme->id,
        'message' => 'Mensagem com espaços',
    ]);
});

test('share page hides public link until payment is approved', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create([
        'status' => CoupleSiteStatus::PendingPayment,
        'slug' => 'memoria-pendente',
    ]);

    $this->actingAs($user)
        ->get(route('pages.share', $site))
        ->assertOk()
        ->assertSee('Finalize o pagamento para compartilhar')
        ->assertDontSee('/p/memoria-pendente');
});
