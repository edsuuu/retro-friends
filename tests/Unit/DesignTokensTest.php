<?php

declare(strict_types=1);

/**
 * @return array<string, string>
 */
function designTokens(string $theme): array
{
    $css = (string) file_get_contents(__DIR__.'/../../resources/css/tokens.css');
    $selector = $theme === 'dark' ? "/^\.dark,\n\[data-theme='dark'\] \{(.*?)^\}/ms" : "/^:root,\n\[data-theme='light'\] \{(.*?)^\}/ms";

    preg_match($selector, $css, $block);
    preg_match_all('/--([a-z0-9-]+): (#[0-9a-f]{6});/', $block[1] ?? '', $tokens);

    return array_combine($tokens[1], $tokens[2]);
}

function luminance(string $color): float
{
    [$red, $green, $blue] = array_map(function (string $part): float {
        $value = hexdec($part) / 255;

        return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }, mb_str_split(mb_substr($color, 1), 2));

    return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
}

function contrast(string $front, string $back): float
{
    $values = [luminance($front), luminance($back)];

    return (max($values) + 0.05) / (min($values) + 0.05);
}

/** Mistura em sRGB, como o color-mix do fundo de selo e aviso. */
function tint(string $color, string $paper, float $amount): string
{
    $mixed = array_map(
        fn (string $front, string $back): string => sprintf('%02x', (int) round(hexdec($front) * $amount + hexdec($back) * (1 - $amount))),
        mb_str_split(mb_substr($color, 1), 2),
        mb_str_split(mb_substr($paper, 1), 2),
    );

    return '#'.implode('', $mixed);
}

test('o contraste conhecido confere', function (): void {
    expect(contrast('#000000', '#ffffff'))->toEqualWithDelta(21, 0.01)
        ->and(contrast('#777777', '#ffffff'))->toEqualWithDelta(4.48, 0.01);
});

test('os pares de texto passam de 4,5 para 1', function (string $theme): void {
    $tokens = designTokens($theme);

    foreach (['ink', 'ink-2', 'stamp', 'film', 'danger', 'ok', 'warn'] as $front) {
        foreach (['paper', 'paper-2', 'card'] as $back) {
            expect(contrast($tokens[$front], $tokens[$back]))->toBeGreaterThanOrEqual(4.5, sprintf('%s sobre %s no tema %s', $front, $back, $theme));
        }
    }

    foreach (['stamp', 'danger'] as $button) {
        expect(contrast($tokens['on-stamp'], $tokens[$button]))->toBeGreaterThanOrEqual(4.5, sprintf('on-stamp sobre %s no tema %s', $button, $theme));
    }

    expect(contrast($tokens['on-album'], $tokens['album']))->toBeGreaterThanOrEqual(4.5, 'on-album no tema '.$theme);

    foreach (['ink-2', 'ok', 'warn', 'danger'] as $tone) {
        expect(contrast($tokens[$tone], tint($tokens[$tone], $tokens['card'], 0.12)))->toBeGreaterThanOrEqual(4.5, sprintf('selo %s no tema %s', $tone, $theme));
    }
})->with(['light', 'dark']);

test('a borda de controle passa de 3 para 1', function (string $theme): void {
    $tokens = designTokens($theme);

    foreach (['paper', 'paper-2', 'card'] as $back) {
        expect(contrast($tokens['line'], $tokens[$back]))->toBeGreaterThanOrEqual(3, sprintf('line sobre %s no tema %s', $back, $theme));
    }
})->with(['light', 'dark']);
