<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

test('icons.svg tem todos os ícones das telas e nenhum a mais', function (): void {
    preg_match_all('/<symbol id="([a-z0-9_]+)"/', (string) file_get_contents(__DIR__.'/../../public/images/icons.svg'), $symbols);

    $code = '';

    foreach (Finder::create()->files()->in([__DIR__.'/../../resources/views', __DIR__.'/../../app/Livewire'])->name('*.php') as $file) {
        $code .= $file->getContents();
    }

    preg_match_all('/(?:<x-ui\.icon name=|\sicon=|\'icon\' => )["\']([a-z0-9_]+)["\']/', $code, $used);

    // 'favorite' é o ícone guardado em cada capítulo da linha do tempo, que nenhum modelo desenha.
    expect(array_diff($used[1], $symbols[1], ['favorite']))->toBe([])
        // Aviso e sessão escolhem o ícone no código, então aqui basta o nome aparecer entre aspas.
        ->and(array_filter($symbols[1], fn (string $name): bool => preg_match('/["\']'.$name.'["\']/', $code) !== 1))->toBe([]);
});
