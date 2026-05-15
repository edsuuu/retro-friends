<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ThemeCategory;
use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Theme>
 */
final class ThemeFactory extends Factory
{
    protected $model = Theme::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'category' => fake()->randomElement(ThemeCategory::cases()),
            'layout_key' => fake()->randomElement(['classic-photo', 'clean', 'refined-photo']),
            'preview_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
            'tokens' => ['primary' => '#795649'],
            'is_active' => true,
        ];
    }
}
