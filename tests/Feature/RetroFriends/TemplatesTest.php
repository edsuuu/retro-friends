<?php

declare(strict_types=1);

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;

test('a galeria leva aos doze modelos e cada um abre sem gravar nada', function (): void {
    $gallery = $this->get(route('templates.index'))->assertOk();

    foreach (config('public_site.templates') as $type => $templates) {
        foreach ($templates as $template => $name) {
            $gallery->assertSee(route('templates.show', [$type, $template]));

            $this->get(route('templates.show', [$type, $template]))
                ->assertOk()
                ->assertSee('Exemplo do modelo '.$name)
                ->assertSee('<title>Modelo '.$name, false)
                // Classe com "@" e parêntese dentro de @class faz o Blade deixar o código na tela.
                ->assertDontSee('@class')
                ->assertDontSee('$variant');

            expect(CoupleSite::example(CoupleSiteType::from($type), $template)->templateComponent())
                ->toBe('public.templates.'.$type.'.'.$template);
        }
    }

    expect(CoupleSite::query()->count())->toBe(0);
});

test('tipo ou modelo fora da lista dá 404', function (): void {
    $this->get('/modelos/couple/polaroid')->assertOk();
    $this->get('/modelos/couple/inexistente')->assertNotFound()->assertSee('Página não encontrada');
    $this->get('/modelos/inexistente/classico')->assertNotFound();
    $this->get('/modelos/friendship/polaroid')->assertNotFound();
});

test('nenhuma imagem de apoio vem de fora e todas existem', function (): void {
    foreach (config('public_site.photos') as $photos) {
        expect($photos)->toHaveCount(4);

        foreach ($photos as $photo) {
            expect(public_path($photo))->toBeFile();
        }
    }
});

test('a cor de fundo do cliente escolhe a letra que se lê em cima dela', function (string $color, string $theme): void {
    $site = CoupleSite::example(CoupleSiteType::Couple, 'classico');
    $site->content = ['background_color' => $color];

    expect($site->backgroundTheme())->toBe($theme);
})->with([['#101820', 'dark'], ['#fff1e0', 'light'], ['', '']]);
