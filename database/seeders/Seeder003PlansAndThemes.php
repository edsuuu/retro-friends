<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

final class Seeder003PlansAndThemes extends Seeder
{
    public function run(): void
    {
        Plan::query()->updateOrCreate(['name' => 'Essencial'], [
            'price_cents' => 2490,
            'duration_days' => 365,
            'photo_limit' => 5,
            'features' => ['1 página personalizada', 'No ar por 1 ano', 'QR Code para compartilhar'],
            'is_active' => true,
            'highlight' => false,
            'external_product_id' => 'prod_ePwMcEAfuZSza1jtxCHzTzQB',
        ]);

        Plan::query()->updateOrCreate(['name' => 'Completo'], [
            'price_cents' => 4490,
            'duration_days' => 1095,
            'photo_limit' => 10,
            'features' => ['O dobro de fotos', 'No ar por 3 anos', 'Música ou link externo', 'QR Code para compartilhar'],
            'is_active' => true,
            'highlight' => true,
            'external_product_id' => 'prod_f3bMrkYTZpE3sWUgR0N6tuCk',
        ]);

        Plan::query()->updateOrCreate(['name' => 'Premium'], [
            'price_cents' => 6990,
            'duration_days' => null,
            'photo_limit' => 15,
            'features' => ['15 fotos na galeria', 'Sem data para sair do ar', 'Música ou link externo', 'Prioridade em novos recursos'],
            'is_active' => true,
            'highlight' => false,
            'external_product_id' => 'prod_Hd534MPKypP60qzFmcTd2MMX',
        ]);
    }
}
