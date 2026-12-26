<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Services\Media\CoupleSitePhotoService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('landing page loads for guests', function (): void {
    $this->get(route('home'))->assertOk()->assertSee('Guarde momentos especiais');
});

test('active public page resolves by slug', function (): void {
    $site = CoupleSite::factory()->active()->create(['title' => 'Ana e Gabriel']);

    $this->get(route('public-sites.show', [$site->user_id, $site->slug]))
        ->assertOk()
        ->assertSee('Ana e Gabriel');
});

test('draft public page is not visible', function (): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::Draft]);

    $this->get(route('public-sites.show', [$site->user_id, $site->slug]))->assertNotFound();
});

test('public birthday page uses the birthday template', function (): void {
    $site = CoupleSite::factory()->active()->create([
        'type' => CoupleSiteType::Birthday,
        'title' => 'Parabéns, Julia',
    ]);

    $this->get(route('public-sites.show', [$site->user_id, $site->slug]))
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
        ->assertSee('Modelos')
        ->assertSee('Planos');
});

test('a página pública leva o título, a mensagem e só a capa do cliente para o cartão de link', function (): void {
    Storage::fake('local');

    $site = CoupleSite::factory()->active()->create([
        'title' => 'Ana & Gabriel',
        'message' => 'Dez anos de "histórias" juntos.',
    ]);
    $url = route('public-sites.show', [$site->user_id, $site->slug]);

    $this->get($url)
        ->assertOk()
        ->assertSee('<title>Ana &amp; Gabriel - ', false)
        ->assertSee('<meta property="og:title" content="Ana &amp; Gabriel">', false)
        ->assertSee('<meta name="description" content="Dez anos de &quot;histórias&quot; juntos.">', false)
        ->assertDontSee('og:image');

    resolve(CoupleSitePhotoService::class)->store($site, UploadedFile::fake()->image('capa.jpg'), 0, true);

    $this->get($url)->assertSee('<meta property="og:image" content="http', false);
});
