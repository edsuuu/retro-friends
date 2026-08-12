<?php

declare(strict_types=1);

use App\Models\Plan;
use Database\Seeders\Seeder003PlansAndThemes;
use Illuminate\Support\Facades\Http;

test('o seeder grava os ids de produto dos planos', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    Http::fake();

    $this->seed(Seeder003PlansAndThemes::class);

    expect(Plan::query()->whereNotNull('external_product_id')->count())->toBe(3)
        ->and(Plan::query()->pluck('external_product_id')->unique())->toHaveCount(3);

    // Com id informado o gateway não é tocado: o sync() apagaria o produto real antes de recriar.
    Http::assertNothingSent();
});

test('o id do produto não vaza na serialização do plano', function (): void {
    Http::fake();

    $plan = Plan::query()->create([
        'name' => 'Essencial', 'price_cents' => 1, 'duration_days' => 1, 'photo_limit' => 1,
        'features' => [], 'is_active' => true, 'external_product_id' => 'prod_secreto',
    ]);

    expect($plan->toArray())->not->toHaveKey('external_product_id')
        ->and($plan->toJson())->not->toContain('prod_secreto')
        // Segue legível para quem precisa dele de propósito, como o checkout.
        ->and($plan->external_product_id)->toBe('prod_secreto');
});

test('renomear ou repreçar plano com id não mexe no produto do gateway', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    Http::fake();

    $plan = Plan::query()->create([
        'name' => 'Essencial', 'price_cents' => 1, 'duration_days' => 1, 'photo_limit' => 1,
        'features' => [], 'is_active' => true, 'external_product_id' => 'prod_manual',
    ]);

    $plan->update(['name' => 'Essencial renomeado', 'price_cents' => 9999]);

    expect($plan->fresh()->external_product_id)->toBe('prod_manual');

    Http::assertNothingSent();
});
