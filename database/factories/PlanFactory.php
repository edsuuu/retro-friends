<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
final class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Lembrança', 'História', 'Eternidade']),
            'price_cents' => fake()->numberBetween(2900, 9900),
            'duration_days' => fake()->optional()->numberBetween(30, 1095),
            'photo_limit' => fake()->randomElement([5, 10, 20]),
            'features' => ['Página personalizada', 'QR Code'],
            'is_active' => true,
            'highlight' => false,
            'external_product_id' => 'prod_'.fake()->unique()->bothify('??######'),
            'sync_status' => Plan::SYNC_STATUS_SYNCED,
        ];
    }

    public function pendingSync(): self
    {
        return $this->state([
            'external_product_id' => null,
            'sync_status' => Plan::SYNC_STATUS_PENDING,
        ]);
    }
}
