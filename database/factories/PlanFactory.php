<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PlanType;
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
            'name' => fake()->randomElement(['Essencial', 'Premium', 'Legado']),
            'type' => fake()->randomElement(PlanType::cases()),
            'price_cents' => fake()->numberBetween(3900, 19900),
            'duration_days' => fake()->optional()->numberBetween(30, 1095),
            'photo_limit' => fake()->randomElement([5, 10, 20]),
            'features' => ['Página personalizada', 'QR Code'],
            'is_active' => true,
        ];
    }
}
