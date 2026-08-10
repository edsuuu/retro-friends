<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AuditLogEvent;
use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property AuditLogEvent $event
 * @property string|null $unique_key
 * @property int|null $user_id
 * @property string|null $ip
 * @property string|null $user_agent
 * @property string|null $browser
 * @property string|null $platform
 * @property string|null $device
 * @property bool $is_bot
 * @property string|null $country
 * @property string|null $city
 * @property string|null $method
 * @property string|null $url
 * @property string|null $path
 * @property string|null $route_name
 * @property string|null $referer
 * @property string|null $reason
 * @property int|null $status_code
 * @property string|null $session_id
 * @property array<string, mixed>|null $headers
 * @property array<string, mixed>|null $query
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $cookies
 * @property array<string, mixed>|null $server
 * @property int $login_count
 * @property Carbon|null $first_seen_at
 * @property Carbon|null $last_seen_at
 * @property int|null $blocked_by_user_id
 * @property Carbon|null $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User|null $user
 * @property-read User|null $blockedBy
 */
#[Fillable([
    'event',
    'unique_key',
    'user_id',
    'ip',
    'user_agent',
    'browser',
    'platform',
    'device',
    'is_bot',
    'country',
    'city',
    'method',
    'url',
    'path',
    'route_name',
    'referer',
    'reason',
    'status_code',
    'session_id',
    'headers',
    'query',
    'payload',
    'cookies',
    'server',
    'login_count',
    'first_seen_at',
    'last_seen_at',
    'blocked_by_user_id',
    'expires_at',
])]
final class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function blockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_by_user_id');
    }

    public function isActive(): bool
    {
        return is_null($this->expires_at) || $this->expires_at->isFuture();
    }

    /**
     * @param  Builder<AuditLog>  $query
     * @return Builder<AuditLog>
     */
    protected function scopeEvent(Builder $query, AuditLogEvent $event): Builder
    {
        return $query->where('event', $event->value);
    }

    /**
     * @param  Builder<AuditLog>  $query
     * @return Builder<AuditLog>
     */
    protected function scopeActiveBlock(Builder $query): Builder
    {
        return $query->event(AuditLogEvent::IpBlocked)
            ->where(function (Builder $inner): void {
                $inner->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'event' => AuditLogEvent::class,
            'is_bot' => 'boolean',
            'headers' => 'array',
            'query' => 'array',
            'payload' => 'array',
            'cookies' => 'array',
            'server' => 'array',
            'login_count' => 'integer',
            'first_seen_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
