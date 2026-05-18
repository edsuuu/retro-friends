<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\UnauthorizedAccessLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UnauthorizedAccessLog>
 */
final class UnauthorizedAccessLogFactory extends Factory
{
    protected $model = UnauthorizedAccessLog::class;

    public function definition(): array
    {
        return [
            'ip' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'method' => 'GET',
            'url' => fake()->url(),
            'path' => '/painel',
            'reason' => 'forbidden',
            'status_code' => 403,
            'is_bot' => false,
        ];
    }
}
