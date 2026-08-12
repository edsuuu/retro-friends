<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Override;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $external_id
 * @property string $name
 * @property string $email
 */
#[Fillable(['name', 'email', 'password', 'email_verified_at', 'google_id', 'avatar_url', 'password_set_manually', 'blocked_at', 'blocked_reason'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
final class User extends Authenticatable implements Auditable, FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasRoles;
    use Notifiable;
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;
    use TwoFactorAuthenticatable;

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function shortName(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->implode(' ');
    }

    /**
     * @return HasMany<CoupleSite, $this>
     */
    public function coupleSites(): HasMany
    {
        return $this->hasMany(CoupleSite::class);
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return MorphMany<File, $this>
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return HasMany<Ticket, $this>
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * @return HasMany<UserIpLog, $this>
     */
    public function ipLogs(): HasMany
    {
        return $this->hasMany(UserIpLog::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole('Administrador');
    }

    /**
     * Identificador público do usuário: entra no começo do slug para que dois usuários
     * possam nomear a página do mesmo jeito sem colidir. Nunca expõe o id interno.
     */
    public static function freshExternalId(): string
    {
        do {
            $externalId = Str::lower(Str::random(8));
        } while (self::query()->withTrashed()->where('external_id', $externalId)->exists());

        return $externalId;
    }

    #[Override]
    protected static function booted(): void
    {
        self::creating(static function (self $user): void {
            $user->external_id ??= self::freshExternalId();
        });
    }

    public function isBlocked(): bool
    {
        return ! is_null($this->blocked_at);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_set_manually' => 'boolean',
            'blocked_at' => 'datetime',
        ];
    }
}
