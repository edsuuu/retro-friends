<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Livewire\CoupleSites\CreateCoupleSite;
use App\Models\CoupleSite;
use App\Models\Theme;
use App\Models\User;
use Livewire\Livewire;

test('user cannot edit another users page', function (): void {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $site = CoupleSite::factory()->for($owner)->create();

    $this->actingAs($other)
        ->get(route('pages.edit', $site))
        ->assertNotFound();
});

test('create page livewire validates required fields', function (): void {
    Theme::factory()->create();

    $this->actingAs(User::factory()->create());

    Livewire::test(CreateCoupleSite::class)
        ->call('save')
        ->assertHasErrors(['title' => 'required']);
});

test('share page hides public link until payment is approved', function (): void {
    $user = User::factory()->create();
    $site = CoupleSite::factory()->for($user)->create([
        'status' => CoupleSiteStatus::PendingPayment,
        'slug' => 'memoria-pendente',
    ]);

    $this->actingAs($user)
        ->get(route('pages.share', $site))
        ->assertOk()
        ->assertSee('Finalize o pagamento para compartilhar')
        ->assertDontSee('/p/memoria-pendente');
});
