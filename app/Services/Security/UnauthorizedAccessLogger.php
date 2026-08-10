<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Enums\AuditLogEvent;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;

final readonly class UnauthorizedAccessLogger
{
    /**
     * @var list<string>
     */
    private const array SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'token',
        '_token',
        'authorization',
        'cookie',
        'set-cookie',
        'api_key',
        'api-key',
    ];

    public function __construct(private UserAgentParser $userAgentParser) {}

    public function log(Request $request, int $statusCode, ?string $reason = null): AuditLog
    {
        $userAgent = $request->userAgent();
        $parsed = $this->userAgentParser->parse($userAgent);

        return AuditLog::query()->create([
            'event' => AuditLogEvent::UnauthorizedAccess,
            'user_id' => Auth::id(),
            'ip' => $request->ip(),
            'user_agent' => $userAgent !== null ? mb_substr($userAgent, 0, 1024) : null,
            'browser' => $parsed['browser'],
            'platform' => $parsed['platform'],
            'device' => $parsed['device'],
            'is_bot' => $parsed['is_bot'],
            'method' => $request->method(),
            'url' => mb_substr($request->fullUrl(), 0, 2048),
            'path' => mb_substr($request->path(), 0, 1024),
            'route_name' => $request->route() instanceof Route
                ? $request->route()->getName()
                : null,
            'referer' => $request->header('referer') !== null
                ? mb_substr((string) $request->header('referer'), 0, 2048)
                : null,
            'reason' => $reason,
            'status_code' => $statusCode,
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'country' => $request->header('CF-IPCountry') !== null
                ? mb_substr((string) $request->header('CF-IPCountry'), 0, 2)
                : null,
            'headers' => $this->sanitize($this->flattenHeaders($request->headers->all())),
            'query' => $this->sanitize($this->normalizeArray($request->query())),
            'payload' => $this->sanitize($this->normalizeArray($request->except(self::SENSITIVE_KEYS))),
            'cookies' => $this->sanitize($this->normalizeArray($request->cookies->all())),
            'server' => $this->sanitize($this->filterServer($this->normalizeArray($request->server->all()))),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function sanitize(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array(mb_strtolower((string) $key), self::SENSITIVE_KEYS, true)) {
                $data[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->sanitize($this->normalizeArray($value));
            }
        }

        return $data;
    }

    /**
     * @param  array<string, array<int, string|null>>  $headers
     * @return array<string, string|null>
     */
    private function flattenHeaders(array $headers): array
    {
        $flat = [];

        foreach ($headers as $name => $values) {
            $flat[$name] = $values[0] ?? null;
        }

        return $flat;
    }

    /**
     * @param  mixed  $value
     * @return array<string, mixed>
     */
    private function normalizeArray($value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $result = [];
        foreach ($value as $key => $item) {
            $result[(string) $key] = $item;
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $server
     * @return array<string, mixed>
     */
    private function filterServer(array $server): array
    {
        $allowed = [
            'REMOTE_ADDR',
            'REMOTE_PORT',
            'SERVER_NAME',
            'SERVER_PORT',
            'REQUEST_TIME',
            'REQUEST_TIME_FLOAT',
            'HTTP_HOST',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_PROTO',
        ];

        return array_intersect_key($server, array_flip($allowed));
    }
}
