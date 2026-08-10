<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Enums\AuditLogEvent;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

final readonly class UserIpLogger
{
    public function __construct(private UserAgentParser $userAgentParser) {}

    public function record(User $user, Request $request): AuditLog
    {
        $ip = $request->ip() ?? '0.0.0.0';
        $userAgent = $request->userAgent();
        $parsed = $this->userAgentParser->parse($userAgent);

        $uniqueKey = AuditLogEvent::UserIpSeen->uniqueKey($user->id, $ip);

        /** @var AuditLog|null $existing */
        $existing = AuditLog::query()->where('unique_key', $uniqueKey)->first();

        if ($existing instanceof AuditLog) {
            $existing->forceFill([
                'user_agent' => $userAgent !== null ? mb_substr($userAgent, 0, 1024) : $existing->user_agent,
                'browser' => $parsed['browser'] ?? $existing->browser,
                'platform' => $parsed['platform'] ?? $existing->platform,
                'device' => $parsed['device'] ?? $existing->device,
                'is_bot' => $parsed['is_bot'],
                'country' => $this->extractCountry($request) ?? $existing->country,
                'headers' => $this->relevantHeaders($request),
                'login_count' => $existing->login_count + 1,
                'last_seen_at' => now(),
            ])->save();

            return $existing;
        }

        return AuditLog::query()->create([
            'event' => AuditLogEvent::UserIpSeen,
            'unique_key' => $uniqueKey,
            'user_id' => $user->id,
            'ip' => $ip,
            'user_agent' => $userAgent !== null ? mb_substr($userAgent, 0, 1024) : null,
            'browser' => $parsed['browser'],
            'platform' => $parsed['platform'],
            'device' => $parsed['device'],
            'is_bot' => $parsed['is_bot'],
            'country' => $this->extractCountry($request),
            'headers' => $this->relevantHeaders($request),
            'login_count' => 1,
            'first_seen_at' => now(),
            'last_seen_at' => now(),
        ]);
    }

    private function extractCountry(Request $request): ?string
    {
        $country = $request->header('CF-IPCountry');

        if (! is_string($country) || $country === '') {
            return null;
        }

        return mb_substr($country, 0, 2);
    }

    /**
     * @return array<string, string|null>
     */
    private function relevantHeaders(Request $request): array
    {
        $keys = [
            'user-agent',
            'accept-language',
            'referer',
            'x-forwarded-for',
            'x-real-ip',
            'cf-connecting-ip',
            'cf-ipcountry',
            'sec-ch-ua',
            'sec-ch-ua-platform',
            'sec-ch-ua-mobile',
        ];

        $result = [];

        foreach ($keys as $key) {
            $value = $request->header($key);
            if (is_string($value) && $value !== '') {
                $result[$key] = mb_substr($value, 0, 500);
            }
        }

        return $result;
    }
}
