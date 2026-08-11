<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UnauthorizedAccessLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $ip
 * @property string|null $user_agent
 * @property string|null $browser
 * @property string|null $platform
 * @property string|null $device
 * @property bool $is_bot
 * @property string|null $method
 * @property string|null $url
 * @property string|null $path
 * @property string|null $route_name
 * @property string|null $referer
 * @property string|null $reason
 * @property int|null $status_code
 * @property string|null $session_id
 * @property string|null $country
 * @property array<string, mixed>|null $headers
 * @property array<string, mixed>|null $query
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $cookies
 * @property array<string, mixed>|null $server
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User|null $user
 */
#[Fillable([
    'user_id',
    'ip',
    'user_agent',
    'browser',
    'platform',
    'device',
    'is_bot',
    'method',
    'url',
    'path',
    'route_name',
    'referer',
    'reason',
    'status_code',
    'session_id',
    'country',
    'headers',
    'query',
    'payload',
    'cookies',
    'server',
])]
final class UnauthorizedAccessLog extends Model
{
    /** @use HasFactory<UnauthorizedAccessLogFactory> */
    use HasFactory;

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string|int|null>
     */
    public function detailRows(): array
    {
        return [
            'Data' => $this->created_at->format('d/m/Y H:i:s'),
            'IP' => $this->ip,
            'Usuário' => $this->user->email ?? 'Anônimo',
            'Método' => $this->method,
            'Status' => $this->status_code,
            'Motivo' => $this->reason,
            'URL' => $this->url,
            'Rota nomeada' => $this->route_name,
            'Referer' => $this->referer,
            'Navegador' => $this->browser,
            'Plataforma' => $this->platform,
            'Dispositivo' => $this->device,
            'Bot' => $this->is_bot ? 'Sim' : 'Não',
            'País' => $this->country,
            'User Agent' => $this->user_agent,
            'Session ID' => $this->session_id,
        ];
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'is_bot' => 'boolean',
            'headers' => 'array',
            'query' => 'array',
            'payload' => 'array',
            'cookies' => 'array',
            'server' => 'array',
        ];
    }
}
