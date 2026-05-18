<?php

declare(strict_types=1);

namespace App\Http\Middleware\Security;

use App\Models\BlockedIp;
use App\Models\User;
use App\Services\Security\UnauthorizedAccessLogger;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final readonly class BlockUnauthorizedAccess
{
    public function __construct(private UnauthorizedAccessLogger $logger) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('account.blocked')) {
            /** @var Response */
            return $next($request);
        }

        $ip = $request->ip();

        if ($ip !== null && $this->isIpBlocked($ip)) {
            $this->logger->log($request, 403, 'ip_blocked');

            abort(403, 'Acesso bloqueado.');
        }

        $user = Auth::user();

        if ($user instanceof User && $user->isBlocked()) {
            $this->logger->log($request, 403, 'user_blocked');

            $reason = $user->blocked_reason;

            Auth::logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $request->session()->flash('blocked_reason', $reason);
            }

            return new RedirectResponse(route('account.blocked'));
        }

        /** @var Response $response */
        $response = $next($request);

        if ($this->isUnauthorizedStatus($response->getStatusCode()) && ! $this->isWhitelisted($request)) {
            $this->logger->log($request, $response->getStatusCode(), $this->reasonForStatus($response->getStatusCode()));
        }

        return $response;
    }

    private function isIpBlocked(string $ip): bool
    {
        return BlockedIp::query()
            ->where('ip', $ip)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    private function isUnauthorizedStatus(int $status): bool
    {
        return in_array($status, [401, 403, 419], true);
    }

    private function reasonForStatus(int $status): string
    {
        return match ($status) {
            401 => 'unauthenticated',
            403 => 'forbidden',
            419 => 'csrf_token_mismatch',
            default => 'unauthorized',
        };
    }

    private function isWhitelisted(Request $request): bool
    {
        $path = $request->path();

        $whitelist = [
            'up',
            'webhooks/*',
            'oauth2/*',
            'livewire/*',
            '_ignition/*',
            'horizon/*',
            'telescope/*',
        ];

        foreach ($whitelist as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        return $path === 'up';
    }
}
