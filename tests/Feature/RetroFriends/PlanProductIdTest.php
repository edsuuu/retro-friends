<?php

declare(strict_types=1);

use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Models\Plan;
use App\Models\User;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayProductService;
use App\Services\Payments\Gateways\AbacatePay\Exceptions\AbacatePayException;
use Database\Seeders\Seeder003PlansAndThemes;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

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

test('mudar o preço ou o nome no painel cria outro produto no gateway', function (array $changes, string $name, int $price): void {
    $plan = Plan::factory()->create(['name' => 'Essencial', 'price_cents' => 2490, 'external_product_id' => 'prod_antigo']);
    $statusDuringCall = null;

    Http::fake([
        '*/products/create' => function () use ($plan, &$statusDuringCall) {
            $statusDuringCall = $plan->fresh()?->sync_status;

            return Http::response(['data' => ['id' => 'prod_novo'], 'success' => true, 'error' => null]);
        },
        '*' => Http::response(),
    ]);

    editPlanInPanel($plan, $changes)->assertNotified('Plano sincronizado com a AbacatePay.');

    expect($statusDuringCall)->toBe(Plan::SYNC_STATUS_SYNCING)
        ->and($plan->refresh()->isSynced())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_novo')
        ->and($plan->price_cents)->toBe($price);

    Http::assertSent(fn (Request $request): bool => str_ends_with($request->url(), '/products/create')
        && $request['price'] === $price
        && $request['name'] === $name);
})->with([
    'preço' => [['price_cents' => '34.90'], 'Essencial', 3490],
    'nome' => [['name' => 'Essencial novo'], 'Essencial novo', 2490],
]);

test('se o gateway recusar, o plano editado fica como falho e com o botão de re-sincronizar', function (): void {
    Http::fake([
        '*/products/create' => Http::sequence()
            ->push(['error' => 'Preço recusado'], 400)
            ->push(['data' => ['id' => 'prod_novo'], 'success' => true, 'error' => null]),
        '*' => Http::response(),
    ]);

    $plan = Plan::factory()->create(['price_cents' => 2490, 'external_product_id' => 'prod_antigo']);

    $panel = editPlanInPanel($plan, ['price_cents' => '34.90'])
        ->assertNotified('Falha ao sincronizar')
        ->assertSee('Fora de venda')
        ->assertActionVisible(TestAction::make('resync')->table($plan));

    expect($plan->refresh()->sync_status)->toBe(Plan::SYNC_STATUS_FAILED)
        ->and($plan->sync_error)->toBe('Preço recusado')
        ->and($plan->price_cents)->toBe(3490)
        ->and($plan->external_product_id)->toBe('prod_antigo');

    $panel->callAction(TestAction::make('resync')->table($plan))
        ->assertNotified('Plano sincronizado com a AbacatePay.')
        ->assertDontSee('Fora de venda')
        ->assertActionHidden(TestAction::make('resync')->table($plan));

    expect($plan->refresh()->isSynced())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_novo');
});

test('preço trocado de novo durante a sincronização não vale como sincronizado', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    $plan = Plan::factory()->create(['price_cents' => 3490, 'sync_status' => Plan::SYNC_STATUS_SYNCING, 'external_product_id' => 'prod_antigo']);

    Http::fake([
        '*/products/create' => function () use ($plan) {
            Plan::query()->whereKey($plan->id)->update(['price_cents' => 4490]);

            return Http::response(['data' => ['id' => 'prod_3490'], 'success' => true, 'error' => null]);
        },
        '*' => Http::response(),
    ]);

    expect(fn () => resolve(AbacatePayProductService::class)->sync($plan))->toThrow(AbacatePayException::class);

    expect($plan->refresh()->sync_status)->toBe(Plan::SYNC_STATUS_FAILED)
        ->and($plan->price_cents)->toBe(4490)
        ->and($plan->external_product_id)->toBe('prod_antigo');
});

test('preço gravado logo depois de outra sincronização terminar tira o plano de venda', function (): void {
    $plan = Plan::factory()->create([
        'price_cents' => 3490, 'sync_status' => Plan::SYNC_STATUS_SYNCING, 'sync_error' => 'Recusa antiga', 'external_product_id' => 'prod_antigo',
    ]);
    $duringCall = null;

    Http::fake([
        '*/products/create' => function () use ($plan, &$duringCall) {
            $duringCall = $plan->fresh();

            return Http::response(['data' => ['id' => 'prod_4490'], 'success' => true, 'error' => null]);
        },
        '*' => Http::response(),
    ]);

    beforeNextPlanUpdate(fn () => Plan::query()->whereKey($plan->id)->update([
        'external_product_id' => 'prod_3490', 'sync_status' => Plan::SYNC_STATUS_SYNCED,
    ]));

    editPlanInPanel($plan, ['price_cents' => '44.90'])->assertNotified('Plano sincronizado com a AbacatePay.');

    expect($duringCall?->price_cents)->toBe(4490)
        ->and($duringCall?->external_product_id)->toBe('prod_3490')
        ->and($duringCall?->isOffSale())->toBeTrue()
        ->and($plan->refresh()->isSynced())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_4490')
        ->and($plan->sync_error)->toBeNull();
});

test('edição gravada no instante de concluir a sincronização não vira sincronizada', function (array $changes): void {
    config(['services.abacatepay.token' => 'test-token']);
    $plan = Plan::factory()->create(['name' => 'Essencial', 'price_cents' => 3490, 'sync_status' => Plan::SYNC_STATUS_SYNCING, 'external_product_id' => 'prod_antigo']);

    Http::fake([
        '*/products/create' => Http::response(['data' => ['id' => 'prod_3490'], 'success' => true, 'error' => null]),
        '*' => Http::response(),
    ]);

    beforeNextPlanUpdate(fn () => Plan::query()->whereKey($plan->id)->update([...$changes, 'sync_status' => Plan::SYNC_STATUS_SYNCING]));

    expect(fn () => resolve(AbacatePayProductService::class)->sync($plan))->toThrow(AbacatePayException::class);

    expect($plan->refresh()->isOffSale())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_antigo');
})->with([
    'preço' => [['price_cents' => 4490]],
    'nome' => [['name' => 'Essencial novo']],
]);

test('sincronização atrasada que falha não derruba o preço que já foi aceito', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    $plan = Plan::factory()->create(['price_cents' => 3490, 'sync_status' => Plan::SYNC_STATUS_SYNCING, 'external_product_id' => 'prod_antigo']);

    Http::fake([
        '*/products/create' => function () use ($plan) {
            Plan::query()->whereKey($plan->id)->update([
                'price_cents' => 4490, 'external_product_id' => 'prod_4490', 'sync_status' => Plan::SYNC_STATUS_SYNCED,
            ]);

            return Http::response(['data' => ['id' => 'prod_3490'], 'success' => true, 'error' => null]);
        },
        '*' => Http::response(),
    ]);

    expect(fn () => resolve(AbacatePayProductService::class)->sync($plan))->toThrow(AbacatePayException::class);

    expect($plan->refresh()->isSynced())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_4490')
        ->and($plan->sync_error)->toBeNull();
});

test('depois de sincronizar, o produto antigo é excluído pela rota documentada', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    $plan = Plan::factory()->create(['external_product_id' => 'prod_antigo']);

    Http::fake([
        '*/products/create' => Http::response(['data' => ['id' => 'prod_novo'], 'success' => true, 'error' => null]),
        '*' => Http::response(),
    ]);

    resolve(AbacatePayProductService::class)->sync($plan);

    Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
        && $request->url() === config('services.abacatepay.base_url').'/products/delete?id=prod_antigo'
        && $request->body() === '{}');
    Http::assertSentCount(2);
});

test('se o gateway recusar a exclusão, o plano continua sincronizado e a recusa vai para o log', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    $plan = Plan::factory()->create(['external_product_id' => 'prod_antigo']);

    Http::fake([
        '*/products/create' => Http::response(['data' => ['id' => 'prod_novo'], 'success' => true, 'error' => null]),
        '*' => Http::response(['data' => null, 'success' => false, 'error' => 'Insufficient permissions'], 401),
    ]);

    Log::shouldReceive('channel')->once()->with('daily')->andReturnSelf();
    Log::shouldReceive('warning')->once()->withArgs(fn (string $message, array $context): bool => $context['product_id'] === 'prod_antigo'
        && str_contains((string) $context['message'], 'Insufficient permissions'));

    resolve(AbacatePayProductService::class)->sync($plan);

    expect($plan->refresh()->isSynced())->toBeTrue()
        ->and($plan->external_product_id)->toBe('prod_novo');
});

test('editar o que não vai para o gateway não sincroniza', function (): void {
    Http::fake();

    $plan = Plan::factory()->create(['photo_limit' => 5]);

    editPlanInPanel($plan, ['photo_limit' => 8, 'highlight' => true]);

    expect($plan->refresh()->photo_limit)->toBe(8)
        ->and($plan->isSynced())->toBeTrue();

    Http::assertNothingSent();
});

/**
 * O outro administrador grava entre a leitura e a próxima gravação do plano.
 */
function beforeNextPlanUpdate(Closure $change): void
{
    $done = false;

    DB::beforeExecuting(function (string $query) use ($change, &$done): void {
        if ($done || ! str_starts_with($query, 'update "plans"')) {
            return;
        }

        $done = true;
        $change();
    });
}

/**
 * @param  array<string, mixed>  $changes
 */
function editPlanInPanel(Plan $plan, array $changes): Testable
{
    config(['services.abacatepay.token' => 'test-token']);
    Filament::setCurrentPanel('admin');
    Role::findOrCreate('Administrador');

    $admin = User::factory()->create();
    $admin->assignRole('Administrador');

    return Livewire::actingAs($admin)
        ->test(ManagePlans::class)
        ->callAction(TestAction::make('edit')->table($plan), $changes)
        ->assertHasNoFormErrors();
}
