<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Livewire\Payments\Checkout;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

test('checkout creates a pending payment through livewire', function (): void {
    config([
        'services.abacatepay.token' => 'test-token',
    ]);

    Http::fake(function ($request) {
        $method = data_get($request->data(), 'methods.0');

        return Http::response([
            'data' => [
                'id' => 'abacate_test_checkout_123',
                'status' => 'PENDING',
                'amount' => 9700,
                'url' => null,
                'methods' => [$method],
                'brCode' => null,
                'brCodeBase64' => null,
            ],
        ]);
    });

    $user = User::factory()->create();
    $site = CoupleSite::factory()->for($user)->create();
    $plan = Plan::factory()->create(['price_cents' => 9700]);

    $this->actingAs($user);

    Livewire::test(Checkout::class, ['site' => $site, 'plan' => $plan])
        ->set('buyer_name', 'Maria Souza')
        ->set('buyer_email', 'maria@example.com')
        ->set('payment_method', 'pix')
        ->call('submit');

    $this->assertDatabaseHas('payments', [
        'couple_site_id' => $site->id,
        'plan_id' => $plan->id,
        'status' => PaymentStatus::Pending->value,
        'payment_method' => 'PIX',
        'save_payment_method' => false,
    ]);
});

test('checkout can create a card payment preference', function (): void {
    config([
        'services.abacatepay.token' => 'test-token',
    ]);

    Http::fake(function ($request) {
        $method = data_get($request->data(), 'methods.0');

        return Http::response([
            'data' => [
                'id' => 'abacate_test_checkout_456',
                'status' => 'PENDING',
                'amount' => 9700,
                'url' => null,
                'methods' => [$method],
                'brCode' => null,
                'brCodeBase64' => null,
            ],
        ]);
    });

    $user = User::factory()->create();
    $site = CoupleSite::factory()->for($user)->create();
    $plan = Plan::factory()->create(['price_cents' => 9700]);

    $this->actingAs($user);

    Livewire::test(Checkout::class, ['site' => $site, 'plan' => $plan])
        ->set('buyer_name', 'Maria Souza')
        ->set('buyer_email', 'maria@example.com')
        ->set('payment_method', 'credit_card')
        ->set('save_payment_details', true)
        ->call('submit');

    $this->assertDatabaseHas('payments', [
        'couple_site_id' => $site->id,
        'payment_method' => 'CARD',
        'save_payment_method' => true,
    ]);
});

test('webhook logs invalid payload before returning error', function (): void {
    config(['services.abacatepay.webhook_secret' => null]);

    $this->postJson(route('webhooks.abacatepay'), [
        'event' => 'transparent.completed',
    ], [
        'Authorization' => 'Bearer '.config('app.internal_api_token'),
    ])->assertUnprocessable();

    $log = PaymentWebhookLog::query()->sole();

    expect($log->status)->toBe(PaymentStatus::Approved)
        ->and($log->processed)->toBeFalse()
        ->and($log->error_message)->toBe('Webhook sem ID externo de pagamento.');
});

test('approved webhook activates couple site', function (): void {
    config(['services.abacatepay.webhook_secret' => null]);

    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::PendingPayment]);
    $plan = Plan::factory()->create(['duration_days' => 365]);
    $payment = Payment::factory()->for($site, 'coupleSite')->for($plan)->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'abacate_test_123',
    ]);

    $this->postJson(route('webhooks.abacatepay'), [
        'event' => 'transparent.completed',
        'data' => [
            'transparent' => [
                'id' => 'abacate_test_123',
                'status' => 'PAID',
            ],
        ],
    ], [
        'Authorization' => 'Bearer '.config('app.internal_api_token'),
    ])->assertOk();

    expect($payment->refresh()->status)->toBe(PaymentStatus::Approved)
        ->and($site->refresh()->status)->toBe(CoupleSiteStatus::Active);
});

test('checkout completed webhook activates couple site', function (): void {
    config(['services.abacatepay.webhook_secret' => null]);

    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::PendingPayment]);
    $plan = Plan::factory()->create(['duration_days' => 365]);
    $payment = Payment::factory()->for($site, 'coupleSite')->for($plan)->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'bill_checkout_123',
    ]);

    $this->postJson(route('webhooks.abacatepay'), [
        'id' => 'evt_checkout_123',
        'event' => 'checkout.completed',
        'data' => [
            'checkout' => [
                'id' => 'bill_checkout_123',
                'status' => 'PAID',
                'methods' => ['CARD'],
            ],
        ],
    ], [
        'Authorization' => 'Bearer '.config('app.internal_api_token'),
    ])->assertOk();

    expect($payment->refresh()->status)->toBe(PaymentStatus::Approved)
        ->and($site->refresh()->status)->toBe(CoupleSiteStatus::Active);
});

test('every delivery is logged, including duplicates, without reprocessing', function (): void {
    config(['services.abacatepay.webhook_secret' => null]);

    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::PendingPayment]);
    $plan = Plan::factory()->create(['duration_days' => 365]);
    $payment = Payment::factory()->for($site, 'coupleSite')->for($plan)->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'abacate_dup_1',
    ]);

    $body = [
        'id' => 'evt_dup_1',
        'event' => 'checkout.completed',
        'data' => ['checkout' => ['id' => 'abacate_dup_1', 'status' => 'PAID']],
    ];
    $headers = ['Authorization' => 'Bearer '.config('app.internal_api_token')];

    $this->postJson(route('webhooks.abacatepay'), $body, $headers)->assertOk();
    $this->postJson(route('webhooks.abacatepay'), $body, $headers)->assertOk();

    $logs = PaymentWebhookLog::query()->where('event_id', 'evt_dup_1')->orderBy('id')->get();

    expect($logs)->toHaveCount(2)
        ->and($logs[0]->processed)->toBeTrue()
        ->and($logs[1]->processed)->toBeFalse()
        ->and($logs[1]->error_message)->toBeNull()
        ->and($logs[1]->payment_id)->toBe($payment->id)
        ->and($payment->refresh()->status)->toBe(PaymentStatus::Approved);
});

test('a payload the gateway cannot read is still logged', function (): void {
    config(['services.abacatepay.webhook_secret' => null]);

    $this->postJson(route('webhooks.abacatepay'), ['lixo' => true], [
        'Authorization' => 'Bearer '.config('app.internal_api_token'),
    ])->assertUnprocessable();

    $log = PaymentWebhookLog::query()->sole();

    expect($log->payload)->toBe(['lixo' => true])
        ->and($log->processed)->toBeFalse()
        ->and($log->error_message)->toBe('Webhook sem ID externo de pagamento.');
});

test('o checkout trava o e-mail e o nome já completo', function (): void {
    $user = User::factory()->create(['name' => 'Ana Silva', 'email' => 'ana@example.com']);
    $site = CoupleSite::factory()->for($user)->create(['title' => 'Ana e Joao', 'slug' => 'ana-e-joao']);
    $plan = Plan::factory()->create();

    $component = Livewire::actingAs($user)->test(Checkout::class, ['site' => $site, 'plan' => $plan]);

    expect($component->instance()->nameLocked())->toBeTrue();

    $component->assertSee('readonly', escape: false);
});

test('nome sem sobrenome precisa ser completado e vai para o cadastro', function (): void {
    config(['services.abacatepay.token' => 'test-token']);
    Http::fake(['*' => Http::response(['data' => ['id' => 'ext_1', 'url' => 'https://pay.test/1']], 200)]);

    $user = User::factory()->create(['name' => 'Ana']);
    $site = CoupleSite::factory()->for($user)->create(['title' => 'Festa da Ana', 'slug' => 'festa-da-ana']);
    $plan = Plan::factory()->create(['external_product_id' => 'prod_1']);

    $component = Livewire::actingAs($user)->test(Checkout::class, ['site' => $site, 'plan' => $plan]);

    expect($component->instance()->nameLocked())->toBeFalse();

    // Continua exigindo nome e sobrenome, igual ao cadastro.
    $component->set('buyer_name', 'Ana')->call('submit')->assertHasErrors('buyer_name');

    $component->set('buyer_name', 'Ana Silva')->set('site_slug', 'festa-da-ana')->call('submit');

    expect($user->fresh()->name)->toBe('Ana Silva');
});

test('endereço ainda derivado do título é confirmado no checkout, sem trocar em silêncio', function (): void {
    $user = User::factory()->create(['name' => 'Ana Silva']);
    $site = CoupleSite::factory()->for($user)->create(['title' => 'Festa da Ana', 'slug' => 'festa-da-ana']);
    $plan = Plan::factory()->create();

    // Outra página já ocupa o endereço desejado.
    CoupleSite::factory()->create(['slug' => 'aniversario-2026']);

    $component = Livewire::actingAs($user)->test(Checkout::class, ['site' => $site, 'plan' => $plan]);

    expect($component->instance()->slugPending())->toBeTrue();

    $component->set('site_slug', 'aniversario-2026');

    expect($component->instance()->slugTaken())->toBeTrue()
        ->and($component->instance()->slugSuggestion())->toBe('aniversario-2026-2');

    // Sem confirmar, o checkout não passa e a página mantém o endereço antigo.
    $component->call('submit')->assertHasErrors('site_slug');

    expect($site->fresh()->slug)->toBe('festa-da-ana');

    $component->call('useSuggestedSlug');

    expect($component->get('site_slug'))->toBe('aniversario-2026-2');
});

test('endereço escolhido pelo usuário no editor não é perguntado de novo', function (): void {
    $user = User::factory()->create(['name' => 'Ana Silva']);
    $site = CoupleSite::factory()->for($user)->create(['title' => 'Festa da Ana', 'slug' => 'nosso-cantinho']);
    $plan = Plan::factory()->create();

    $component = Livewire::actingAs($user)->test(Checkout::class, ['site' => $site, 'plan' => $plan]);

    expect($component->instance()->slugPending())->toBeFalse();
});

test('o webhookSecret da query string não vaza para o log nem para o banco', function (): void {
    config(['services.abacatepay.webhook_secret' => 'segredo-de-producao']);

    $this->postJson(route('webhooks.abacatepay').'?webhookSecret=segredo-de-producao', [
        'event' => 'checkout.completed',
        'data' => ['checkout' => ['id' => 'nao-existe', 'status' => 'PAID']],
    ], ['Authorization' => 'Bearer '.config('app.internal_api_token')])->assertUnprocessable();

    $log = PaymentWebhookLog::query()->sole();

    expect(json_encode($log->payload))->not->toContain('segredo-de-producao')
        ->and($log->payload)->toHaveKey('event');
});
