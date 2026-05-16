<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PlanType;
use App\Models\Concerns\HasEncryptedRouteKey;
use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

/**
 * @property int $id
 * @property string $name
 * @property PlanType $type
 * @property int $price_cents
 * @property int|null $duration_days
 * @property int|null $photo_limit
 * @property array<int, string>|array<string, mixed>|null $features
 * @property bool $is_active
 * @property-read Collection<int, CoupleSite> $coupleSites
 * @property-read Collection<int, Payment> $payments
 */
#[Fillable(['name', 'type', 'price_cents', 'duration_days', 'photo_limit', 'features', 'is_active'])]
final class Plan extends Model
{
    use HasEncryptedRouteKey;

    /** @use HasFactory<PlanFactory> */
    use HasFactory;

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

    public function photoLimit(): int
    {
        return match ($this->type) {
            PlanType::Essential => 5,
            PlanType::Premium => 10,
            PlanType::Legacy => 20,
        };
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

        array_splice($features, 1, 0, ['Até '.$this->photoLimit().' fotos']);

        return $features;
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'type' => PlanType::class,
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
