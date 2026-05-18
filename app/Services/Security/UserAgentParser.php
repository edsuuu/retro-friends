<?php

declare(strict_types=1);

namespace App\Services\Security;

final class UserAgentParser
{
    /**
     * @return array{browser: ?string, platform: ?string, device: ?string, is_bot: bool}
     */
    public function parse(?string $userAgent): array
    {
        if ($userAgent === null || $userAgent === '') {
            return ['browser' => null, 'platform' => null, 'device' => null, 'is_bot' => false];
        }

        return [
            'browser' => $this->detectBrowser($userAgent),
            'platform' => $this->detectPlatform($userAgent),
            'device' => $this->detectDevice($userAgent),
            'is_bot' => $this->detectBot($userAgent),
        ];
    }

    private function detectBrowser(string $userAgent): ?string
    {
        $browsers = [
            'Edge' => '/Edg(e|A|iOS)?\/[\d.]+/i',
            'Chrome' => '/Chrome\/[\d.]+/i',
            'Firefox' => '/Firefox\/[\d.]+/i',
            'Safari' => '/Safari\/[\d.]+/i',
            'Opera' => '/(Opera|OPR)\/[\d.]+/i',
            'Internet Explorer' => '/MSIE|Trident/i',
        ];

        foreach ($browsers as $name => $pattern) {
            if (preg_match($pattern, $userAgent) === 1) {
                return $name;
            }
        }

        return null;
    }

    private function detectPlatform(string $userAgent): ?string
    {
        $platforms = [
            'Windows' => '/Windows NT/i',
            'macOS' => '/Macintosh|Mac OS X/i',
            'iOS' => '/iPhone|iPad|iPod/i',
            'Android' => '/Android/i',
            'Linux' => '/Linux/i',
        ];

        foreach ($platforms as $name => $pattern) {
            if (preg_match($pattern, $userAgent) === 1) {
                return $name;
            }
        }

        return null;
    }

    private function detectDevice(string $userAgent): string
    {
        if (preg_match('/Mobile|iPhone|iPod|Android.*Mobile/i', $userAgent) === 1) {
            return 'Mobile';
        }

        if (preg_match('/iPad|Tablet/i', $userAgent) === 1) {
            return 'Tablet';
        }

        return 'Desktop';
    }

    private function detectBot(string $userAgent): bool
    {
        return preg_match('/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|whatsapp|telegram/i', $userAgent) === 1;
    }
}
