<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Enums\AuditLogEvent;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

final readonly class UserBlockService
{
    /**
     * @return array{user: User, blocked_ips: int}
     */
    public function block(User $user, ?string $reason = null, bool $blockIps = false): array
    {
        $user->forceFill([
            'blocked_at' => now(),
            'blocked_reason' => $reason,
        ])->save();

        $blockedIpCount = 0;

        if ($blockIps) {
            $blockedIpCount = $this->blockUserIps($user, $reason);
        }

        return [
            'user' => $user,
            'blocked_ips' => $blockedIpCount,
        ];
    }

    public function unblock(User $user): User
    {
        $user->forceFill([
            'blocked_at' => null,
            'blocked_reason' => null,
        ])->save();

        return $user;
    }

    private function blockUserIps(User $user, ?string $reason): int
    {
        /** @var list<string> $ips */
        $ips = $user->ipLogs()->pluck('ip')->map(fn (mixed $ip): string => is_string($ip) ? $ip : '')->filter()->unique()->values()->all();

        if ($ips === []) {
            return 0;
        }

        /** @var list<string> $alreadyBlocked */
        $alreadyBlocked = AuditLog::query()
            ->event(AuditLogEvent::IpBlocked)
            ->whereIn('ip', $ips)
            ->pluck('ip')
            ->map(fn (mixed $ip): string => is_string($ip) ? $ip : '')
            ->filter()
            ->all();

        $newIps = array_values(array_diff($ips, $alreadyBlocked));
        $count = 0;
        $blockerId = Auth::id();

        foreach ($newIps as $ip) {
            AuditLog::query()->create([
                'event' => AuditLogEvent::IpBlocked,
                'unique_key' => AuditLogEvent::IpBlocked->uniqueKey(null, $ip),
                'ip' => $ip,
                'reason' => $reason !== null && $reason !== ''
                    ? sprintf('Usuário #%d bloqueado: %s', $user->id, $reason)
                    : sprintf('Usuário #%d bloqueado', $user->id),
                'blocked_by_user_id' => $blockerId,
            ]);
            $count++;
        }

        return $count;
    }
}
