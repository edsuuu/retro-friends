<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;

test('landing page loads for guests', function (): void {
    $this->get(route('home'))->assertOk()->assertSee('Eternize momentos especiais');
});

test('active public page resolves by slug', function (): void {
    $site = CoupleSite::factory()->active()->create(['title' => 'Ana e Gabriel']);

    $this->get(route('public-sites.show', $site->slug))
        ->assertOk()
        ->assertSee('Ana e Gabriel');
});

test('draft public page is not visible', function (): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::Draft]);

    $this->get(route('public-sites.show', $site->slug))->assertNotFound();
});
