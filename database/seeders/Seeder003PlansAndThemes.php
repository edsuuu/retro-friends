<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PlanType;
use App\Models\Plan;
use Illuminate\Database\Seeder;

final class Seeder003PlansAndThemes extends Seeder
{
    public function run(): void
    {
        Plan::query()->updateOrCreate(['type' => PlanType::Essential], [
            'name' => 'Essencial',
            'price_cents' => 4900,
            'duration_days' => 365,
            'photo_limit' => 5,
            'features' => ['1 página personalizada', 'Até 5 fotos', 'QR Code para compartilhar'],
            'is_active' => true,
        ]);

        Plan::query()->updateOrCreate(['type' => PlanType::Premium], [
            'name' => 'Premium',
            'price_cents' => 9700,
            'duration_days' => 1095,
            'photo_limit' => 10,
            'features' => ['1 página premium', 'Até 10 fotos', 'Música/link externo'],
            'is_active' => true,
        ]);

        Plan::query()->updateOrCreate(['type' => PlanType::Legacy], [
            'name' => 'Legado',
            'price_cents' => 19700,
            'duration_days' => null,
            'photo_limit' => 20,
            'features' => ['Página sem expiração', 'Até 20 fotos', 'Galeria completa', 'Prioridade em novos recursos'],
            'is_active' => true,
        ]);
    }
}
