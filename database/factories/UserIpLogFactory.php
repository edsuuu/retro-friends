<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Models\UserIpLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserIpLog>
 */
final class UserIpLogFactory extends Factory
{
    protected $model = UserIpLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ip' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'browser' => 'Chrome',
            'platform' => 'macOS',
            'device' => 'Desktop',
            'is_bot' => false,
            'login_count' => 1,
            'first_seen_at' => now(),
            'last_seen_at' => now(),
        ];
    }
}
