<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserIpLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property int $user_id
 * @property string $ip
 * @property string|null $user_agent
 * @property string|null $browser
 * @property string|null $platform
 * @property string|null $device
 * @property bool $is_bot
 * @property string|null $country
 * @property string|null $city
 * @property array<string, mixed>|null $headers
 * @property int $login_count
 * @property Carbon $first_seen_at
 * @property Carbon $last_seen_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'ip',
    'user_agent',
    'browser',
    'platform',
    'device',
    'is_bot',
    'country',
    'city',
    'headers',
    'login_count',
    'first_seen_at',
    'last_seen_at',
])]
final class UserIpLog extends Model
{
    /** @use HasFactory<UserIpLogFactory> */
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
            'Usuário' => $this->user->email,
            'IP' => $this->ip,
            'Navegador' => $this->browser,
            'Plataforma' => $this->platform,
            'Dispositivo' => $this->device,
            'Bot' => $this->is_bot ? 'Sim' : 'Não',
            'País' => $this->country,
            'Cidade' => $this->city,
            'Logins' => $this->login_count,
            'Primeiro acesso' => $this->first_seen_at->format('d/m/Y H:i:s'),
            'Último acesso' => $this->last_seen_at->format('d/m/Y H:i:s'),
            'User Agent' => $this->user_agent,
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
            'first_seen_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }
}
