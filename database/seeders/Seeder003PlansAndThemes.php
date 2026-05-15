<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PlanType;
use App\Enums\ThemeCategory;
use App\Models\Plan;
use App\Models\Theme;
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
            'features' => ['1 página premium', 'Até 10 fotos', 'Música/link externo', 'Temas sazonais'],
            'is_active' => true,
        ]);

        Plan::query()->updateOrCreate(['type' => PlanType::Legacy], [
            'name' => 'Legado',
            'price_cents' => 19700,
            'duration_days' => null,
            'photo_limit' => 20,
            'features' => ['Página sem expiração', 'Até 20 fotos', 'Galeria completa', 'Prioridade em novos temas'],
            'is_active' => true,
        ]);

        Theme::query()->updateOrCreate(['layout_key' => 'classic-photo'], [
            'name' => 'Romance Editorial',
            'category' => ThemeCategory::Couple,
            'preview_image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
            'tokens' => ['primary' => '#795649', 'accent' => '#e5b8a8'],
            'is_active' => true,
        ]);

        Theme::query()->updateOrCreate(['layout_key' => 'clean'], [
            'name' => 'Minimal Afetivo',
            'category' => ThemeCategory::Retrospective,
            'preview_image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80',
            'tokens' => ['primary' => '#795649', 'accent' => '#e5b8a8'],
            'is_active' => true,
        ]);

        Theme::query()->updateOrCreate(['layout_key' => 'refined-photo'], [
            'name' => 'Fotos Refinadas',
            'category' => ThemeCategory::Friendship,
            'preview_image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=800&q=80',
            'tokens' => ['primary' => '#72594f', 'accent' => '#dcbbb0'],
            'is_active' => true,
        ]);
    }
}
