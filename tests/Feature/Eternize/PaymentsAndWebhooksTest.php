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
        'services.abacatepay.products.essential' => 'prod_essential',
        'services.abacatepay.products.premium' => 'prod_premium',
        'services.abacatepay.products.legacy' => 'prod_legacy',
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
        ->set('buyer_name', 'Maria')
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
        'services.abacatepay.products.essential' => 'prod_essential',
        'services.abacatepay.products.premium' => 'prod_premium',
        'services.abacatepay.products.legacy' => 'prod_legacy',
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
        ->set('buyer_name', 'Maria')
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
