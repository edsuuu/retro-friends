<?php

declare(strict_types=1);

/**
 * O teto real é o menor entre o que o produto promete e o que o PHP aceita:
 * prometer 5MB com upload_max_filesize=2M faz o arquivo sumir sem aviso.
 */
$toKilobytes = static function (string $value): int {
    $number = (int) $value;
    $unit = mb_strtolower(mb_substr(mb_trim($value), -1));

    return match ($unit) {
        'g' => $number * 1024 * 1024,
        'm' => $number * 1024,
        'k' => $number,
        default => (int) ($number / 1024),
    };
};

return [
    'max_kilobytes' => min(
        10240,
        $toKilobytes((string) ini_get('upload_max_filesize')),
        $toKilobytes((string) ini_get('post_max_size')),
    ),

    'max_megabytes' => round(min(
        10240,
        $toKilobytes((string) ini_get('upload_max_filesize')),
        $toKilobytes((string) ini_get('post_max_size')),
    ) / 1024, 1),

    'max_files' => (int) ini_get('max_file_uploads') ?: 20,
];
