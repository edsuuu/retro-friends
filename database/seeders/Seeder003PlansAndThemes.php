<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

final class Seeder003PlansAndThemes extends Seeder
{
    public function run(): void
    {
        Plan::query()
            ->whereIn('name', ['Essencial', 'Premium', 'Legado'])
            ->whereDoesntHave('coupleSites')
            ->whereDoesntHave('payments')
            ->delete();

        Plan::query()
            ->whereIn('name', ['Essencial', 'Premium', 'Legado'])
            ->update(['is_active' => false]);

        Plan::query()->updateOrCreate(['name' => 'Lembrança'], [
            'price_cents' => 2900,
            'duration_days' => 365,
            'photo_limit' => 5,
            'features' => ['1 página personalizada', 'QR Code para compartilhar'],
            'is_active' => true,
            'highlight' => false,
        ]);

        Plan::query()->updateOrCreate(['name' => 'História'], [
            'price_cents' => 5900,
            'duration_days' => 1095,
            'photo_limit' => 10,
            'features' => ['1 página premium', 'Música/link externo', 'QR Code para compartilhar'],
            'is_active' => true,
            'highlight' => true,
        ]);

        Plan::query()->updateOrCreate(['name' => 'Eternidade'], [
            'price_cents' => 9900,
            'duration_days' => null,
            'photo_limit' => 20,
            'features' => ['Página sem expiração', 'Galeria completa', 'Prioridade em novos recursos'],
            'is_active' => true,
            'highlight' => false,
        ]);
    }
}
