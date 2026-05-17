<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CoupleSite>
 */
final class CoupleSiteFactory extends Factory
{
    protected $model = CoupleSite::class;

    public function definition(): array
    {
        $title = fake()->sentence(3);

        $existingTheme = Theme::query()->where('is_active', true)->inRandomOrder()->first();
        $themeId = $existingTheme?->id;

        return [
            'user_id' => User::factory(),
            'theme_id' => $themeId,
            'type' => fake()->randomElement(CoupleSiteType::cases()),
            'title' => $title,
            'people_names' => [fake()->firstName(), fake()->firstName()],
            'main_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'message' => fake()->paragraph(),
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'status' => CoupleSiteStatus::Draft,
            'public_url' => null,
            'music_url' => null,
        ];
    }

    public function active(): self
    {
        return $this->state(function (array $attributes): array {
            $slug = is_string($attributes['slug'] ?? null) ? $attributes['slug'] : 'memoria';

            return [
                'status' => CoupleSiteStatus::Active,
                'public_url' => url('/p/'.$slug),
                'published_at' => now(),
            ];
        });
    }
}
