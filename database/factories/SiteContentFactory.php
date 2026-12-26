<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\SiteContent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<SiteContent>
 */
final class SiteContentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function definition(): array
    {
        return [
            'key' => 'landing.hero.title',
            'value' => fake()->sentence(4),
        ];
    }
}
