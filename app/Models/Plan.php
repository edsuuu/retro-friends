<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

/**
 * @property int $id
 * @property string $name
 * @property int $price_cents
 * @property string|null $external_product_id
 * @property string $sync_status
 * @property string|null $sync_error
 * @property int|null $duration_days
 * @property int|null $photo_limit
 * @property array<int, string>|array<string, mixed>|null $features
 * @property bool $is_active
 * @property bool $highlight
 * @property-read Collection<int, CoupleSite> $coupleSites
 * @property-read Collection<int, Payment> $payments
 */
#[Fillable([
    'name',
    'price_cents',
    'external_product_id',
    'sync_status',
    'sync_error',
    'duration_days',
    'photo_limit',
    'features',
    'is_active',
    'highlight',
])]
#[Hidden(['external_product_id', 'sync_error'])]
final class Plan extends Model
{
    use HasEncryptedRouteKey;

    /** @use HasFactory<PlanFactory> */
    use HasFactory;

    public const string SYNC_STATUS_PENDING = 'pending';

    public const string SYNC_STATUS_SYNCING = 'syncing';

    public const string SYNC_STATUS_SYNCED = 'synced';

    public const string SYNC_STATUS_FAILED = 'failed';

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

    public function formattedPrice(): string
    {
        return 'R$ '.number_format($this->price_cents / 100, 2, ',', '.');
    }

    public function photoLimit(): ?int
    {
        return $this->photo_limit;
    }

    public function hasUnlimitedPhotos(): bool
    {
        return is_null($this->photo_limit);
    }

    public function photoLabel(): string
    {
        return $this->hasUnlimitedPhotos() ? 'Fotos ilimitadas' : 'Até '.$this->photo_limit.' fotos';
    }

    public function isSynced(): bool
    {
        return $this->sync_status === self::SYNC_STATUS_SYNCED
            && ! is_null($this->external_product_id);
    }

    /**
     * Pendente com produto continua à venda: é como o seeder grava os planos. Falhou e Sincronizando são os
     * estados em que o preço da tela pode não ser o do produto que o gateway cobra.
     */
    public function isOffSale(): bool
    {
        return in_array($this->sync_status, [self::SYNC_STATUS_SYNCING, self::SYNC_STATUS_FAILED], true)
            || is_null($this->external_product_id);
    }

    /**
     * @return array<int, string>
     */
    public function displayFeatures(): array
    {
        $features = array_filter(array_map(
            fn (mixed $feature): ?string => is_scalar($feature) ? (string) $feature : null,
            $this->features ?? [],
        ));

        $features = array_values(array_filter(
            $features,
            fn (string $feature): bool => ! str_contains(mb_strtolower($feature), 'foto'),
        ));

        array_splice($features, 1, 0, [$this->photoLabel()]);

        return $features;
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_active' => 'boolean',
            'highlight' => 'boolean',
        ];
    }
}
