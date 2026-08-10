<?php

declare(strict_types=1);

namespace App\Enums;

enum AuditLogEvent: string
{
    case IpBlocked = 'ip_blocked';
    case UnauthorizedAccess = 'unauthorized_access';
    case UserIpSeen = 'user_ip_seen';

    public function label(): string
    {
        return match ($this) {
            self::IpBlocked => 'IP bloqueado',
            self::UnauthorizedAccess => 'Acesso não autorizado',
            self::UserIpSeen => 'IP de usuário',
        };
    }

    /**
     * Chave que garante unicidade por evento. Nulo = evento append-only
     * (o MySQL permite vários NULL num índice UNIQUE).
     */
    public function uniqueKey(?int $userId, string $ip): ?string
    {
        return match ($this) {
            self::IpBlocked => 'ip_blocked:'.$ip,
            self::UserIpSeen => 'user_ip_seen:'.$userId.':'.$ip,
            self::UnauthorizedAccess => null,
        };
    }
}
