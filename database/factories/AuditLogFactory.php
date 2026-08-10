<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AuditLogEvent;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
final class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        return [
            'event' => AuditLogEvent::UnauthorizedAccess,
            'unique_key' => null,
            'ip' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'is_bot' => false,
            'login_count' => 1,
        ];
    }

    public function ipBlocked(?string $ip = null): self
    {
        $ip ??= fake()->ipv4();

        return $this->state([
            'event' => AuditLogEvent::IpBlocked,
            'unique_key' => AuditLogEvent::IpBlocked->uniqueKey(null, $ip),
            'ip' => $ip,
        ]);
    }

    public function userIpSeen(int $userId, ?string $ip = null): self
    {
        $ip ??= fake()->ipv4();

        return $this->state([
            'event' => AuditLogEvent::UserIpSeen,
            'unique_key' => AuditLogEvent::UserIpSeen->uniqueKey($userId, $ip),
            'user_id' => $userId,
            'ip' => $ip,
            'first_seen_at' => now(),
            'last_seen_at' => now(),
        ]);
    }
}
