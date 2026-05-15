<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CoupleSite;
use App\Models\CoupleSitePhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoupleSitePhoto>
 */
final class CoupleSitePhotoFactory extends Factory
{
    protected $model = CoupleSitePhoto::class;

    public function definition(): array
    {
        return [
            'couple_site_id' => CoupleSite::factory(),
            'path' => 'couple-sites/demo/'.fake()->uuid().'.jpg',
            'disk' => 'public',
            'caption' => fake()->optional()->sentence(4),
            'sort_order' => fake()->numberBetween(0, 8),
            'is_cover' => false,
        ];
    }
}
