<?php

declare(strict_types=1);

namespace App\Services\QrCode;

use chillerlan\QRCode\QRCode;

final class GenerateQrCodeService
{
    public function dataUri(string $url): string
    {
        $dataUri = (new QRCode)->render($url);

        return is_string($dataUri) ? $dataUri : '';
    }
}
