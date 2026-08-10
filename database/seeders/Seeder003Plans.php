<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

final class Seeder003Plans extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Lembrança',
                'price_cents' => 2900,
                'duration_days' => 365,
                'photo_limit' => 5,
                'features' => ['1 página personalizada', 'QR Code para compartilhar'],
                'highlight' => false,
            ],
            [
                'name' => 'História',
                'price_cents' => 5900,
                'duration_days' => 1095,
                'photo_limit' => 10,
                'features' => ['1 página premium', 'Música/link externo', 'QR Code para compartilhar'],
                'highlight' => true,
            ],
            [
                'name' => 'Eternidade',
                'price_cents' => 9900,
                'duration_days' => null,
                'photo_limit' => 20,
                'features' => ['Página sem expiração', 'Galeria completa', 'Prioridade em novos recursos'],
                'highlight' => false,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['name' => $plan['name']], [
                'price_cents' => $plan['price_cents'],
                'duration_days' => $plan['duration_days'],
                'photo_limit' => $plan['photo_limit'],
                'features' => $plan['features'],
                'highlight' => $plan['highlight'],
                'is_active' => true,
            ]);
        }
    }
}
