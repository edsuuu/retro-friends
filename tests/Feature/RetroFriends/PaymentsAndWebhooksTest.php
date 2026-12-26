<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Livewire\Payments\Checkout;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Models\Plan;
use App\Models\User;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\CoupleSites\DTO\CreateCoupleSiteData;
use App\Services\Payments\DTO\CreatePaymentData;
use App\Services\Payments\Exceptions\PlanSaleException;
use App\Services\Payments\PaymentService;
use Database\Seeders\Seeder003PlansAndThemes;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/**
 * Assina o corpo como a AbacatePay faz: HMAC-SHA256 do JSON cru com a chave pública.
 *
 * @param  array<string, mixed>  $body
 * @return array<string, string>
 */
function abacateWebhookHeaders(array $body): array
{
    $publicKey = (string) config('services.abacatepay.webhook_public_key');

    return [
        'X-Webhook-Signature' => base64_encode(
            hash_hmac('sha256', (string) json_encode($body), $publicKey, true)
        ),
    ];
}

function abacateWebhookUrl(): string
{
    return route('webhooks.abacatepay', ['webhookSecret' => config('services.abacatepay.webhook_secret')]);
}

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

test('checkout de página publicada não tira a página do ar', function (CoupleSiteStatus $before, CoupleSiteStatus $after): void {
    config(['services.abacatepay.token' => 'test-token']);
    Http::fake(['*' => Http::response(['data' => ['id' => 'ext_1', 'url' => 'https://pay.test/1']])]);

    $user = User::factory()->create(['name' => 'Ana Silva']);
    $site = CoupleSite::factory()->for($user)->create(['status' => $before]);

    Livewire::actingAs($user)
        ->test(Checkout::class, ['site' => $site, 'plan' => Plan::factory()->create()])
        ->call('submit')
        ->assertHasNoErrors();

    expect(Payment::query()->count())->toBe(1)
        ->and($site->fresh()->status)->toBe($after);
})->with([
    'publicada continua no ar' => [CoupleSiteStatus::Active, CoupleSiteStatus::Active],
    'rascunho espera o pagamento' => [CoupleSiteStatus::Draft, CoupleSiteStatus::PendingPayment],
]);

/**
 * O pedido ao gateway devolve um checkout válido: sem a conferência, a cobrança sairia.
 */
function openCheckout(Plan $plan): Testable
{
    config(['services.abacatepay.token' => 'test-token']);
    Http::fake(['*' => Http::response(['data' => ['id' => 'ext_1', 'url' => 'https://pay.test/1']])]);

    $user = User::factory()->create(['name' => 'Ana Silva']);
    $site = CoupleSite::factory()->for($user)->create(['status' => CoupleSiteStatus::Draft]);

    return Livewire::actingAs($user)->test(Checkout::class, ['site' => $site, 'plan' => $plan]);
}

test('plano fora de venda avisa no checkout e não gera cobrança', function (array $state): void {
    $checkout = openCheckout(Plan::factory()->create($state))
        ->assertSee('está fora de venda no momento')
        ->assertDontSee('Ir para o pagamento')
        ->call('submit')
        ->assertNoRedirect()
        ->assertSee('está fora de venda no momento');

    Http::assertNothingSent();

    expect(Payment::query()->count())->toBe(0)
        ->and($checkout->instance()->site->fresh()->status)->toBe(CoupleSiteStatus::Draft);
})->with([
    'preço recusado' => [['sync_status' => Plan::SYNC_STATUS_FAILED]],
    'preço em sincronização' => [['sync_status' => Plan::SYNC_STATUS_SYNCING]],
    'sem produto no gateway' => [['sync_status' => Plan::SYNC_STATUS_PENDING, 'external_product_id' => null]],
]);

test('os planos do seeder, pendentes e com produto, continuam à venda', function (): void {
    $this->seed(Seeder003PlansAndThemes::class);

    expect(Plan::query()->pluck('sync_status')->unique()->all())->toBe([Plan::SYNC_STATUS_PENDING]);

    openCheckout(Plan::query()->where('name', 'Completo')->sole())
        ->assertDontSee('fora de venda')
        ->call('submit')
        ->assertRedirect('https://pay.test/1');

    expect(Payment::query()->count())->toBe(1);
});

test('plano que sai de venda com o checkout aberto não cobra, e volta a cobrar quando o preço é aceito', function (): void {
    $plan = Plan::factory()->create(['price_cents' => 2490]);
    $checkout = openCheckout($plan)->assertDontSee('fora de venda');

    $plan->update(['price_cents' => 3490, 'sync_status' => Plan::SYNC_STATUS_FAILED]);
    $checkout->call('submit')->assertNoRedirect()->assertSee('está fora de venda no momento');

    $plan->update(['sync_status' => Plan::SYNC_STATUS_SYNCED]);
    $checkout->call('submit')->assertNoRedirect()->assertSee('mudou de R$ 24,90 para R$ 34,90');

    Http::assertNothingSent();

    $checkout->call('submit')->assertRedirect('https://pay.test/1');
});

test('preço que mudou com o checkout aberto só é cobrado depois de confirmado', function (): void {
    $plan = Plan::factory()->create(['price_cents' => 2490]);
    $checkout = openCheckout($plan)->assertSee('R$ 24,90')->assertDontSee('mudou de');

    $plan->update(['price_cents' => 3490, 'external_product_id' => 'prod_novo']);

    // Mexer na tela não troca o valor em silêncio.
    $checkout->set('payment_method', 'credit_card')->assertSee('R$ 24,90')->assertDontSee('R$ 34,90');

    $checkout->call('submit')
        ->assertNoRedirect()
        ->assertSee('mudou de R$ 24,90 para R$ 34,90')
        ->assertSee('Confirmar e pagar R$ 34,90');

    Http::assertNothingSent();
    expect(Payment::query()->count())->toBe(0);

    $checkout->call('submit')->assertRedirect('https://pay.test/1');

    Http::assertSent(fn (Request $request): bool => $request['items'][0]['id'] === 'prod_novo');
    expect(Payment::query()->count())->toBe(1);
});

test('o serviço recusa a cobrança mesmo com o plano carregado antes da mudança', function (array $change, string $message): void {
    Http::fake();

    $plan = Plan::factory()->create(['price_cents' => 2490]);
    $site = CoupleSite::factory()->create();
    Plan::query()->whereKey($plan->id)->update($change);

    expect(fn () => resolve(PaymentService::class)->createPayment(new CreatePaymentData(
        buyer: $site->user,
        site: $site,
        plan: $plan,
        shownPriceCents: 2490,
        buyerName: 'Ana Silva',
        buyerEmail: 'ana@example.com',
    )))->toThrow(PlanSaleException::class, $message);

    Http::assertNothingSent();
})->with([
    'fora de venda' => [['sync_status' => Plan::SYNC_STATUS_FAILED], 'fora de venda'],
    'preço diferente' => [['price_cents' => 3490], 'preço'],
]);

test('checkout não oferece cupom que o gateway não cobra', function (): void {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Checkout::class, ['site' => CoupleSite::factory()->for($user)->create(), 'plan' => Plan::factory()->create()])
        ->assertDontSee('cupom')
        ->assertDontSee('Cupom')
        ->assertDontSeeHtml('wire:model="coupon"')
        ->set('discountCents', 500)
        ->assertDontSee('Desconto');
});

test('webhook logs invalid payload before returning error', function (): void {
    $body = ['event' => 'transparent.completed'];

    $this->postJson(abacateWebhookUrl(), $body, abacateWebhookHeaders($body))
        ->assertUnprocessable();

    $log = PaymentWebhookLog::query()->sole();

    expect($log->status)->toBe(PaymentStatus::Approved)
        ->and($log->processed)->toBeFalse()
        ->and($log->error_message)->toBe('Webhook sem ID externo de pagamento.');
});

test('webhook sem assinatura válida é rejeitado', function (): void {
    $body = ['id' => 'evt_forjado', 'event' => 'checkout.completed'];

    $this->postJson(abacateWebhookUrl(), $body)->assertUnauthorized();
    $this->postJson(abacateWebhookUrl(), $body, ['X-Webhook-Signature' => 'assinatura-errada'])
        ->assertUnauthorized();
    $this->postJson(abacateWebhookUrl(), ['id' => 'outro'], abacateWebhookHeaders($body))
        ->assertUnauthorized();

    expect(PaymentWebhookLog::query()->count())->toBe(0);
});

test('webhook com segredo ausente ou inválido é rejeitado', function (array $query): void {
    config(['services.abacatepay.webhook_secret' => 'segredo-do-teste']);

    $body = ['id' => 'evt_1', 'event' => 'checkout.completed'];

    $this->postJson(route('webhooks.abacatepay', $query), $body, abacateWebhookHeaders($body))
        ->assertUnauthorized();

    expect(PaymentWebhookLog::query()->count())->toBe(0);
})->with([
    'ausente' => [[]],
    'errado' => [['webhookSecret' => 'outro-segredo']],
    'em lista' => [['webhookSecret' => ['segredo-do-teste']]],
]);

test('webhook sem segredo configurado é rejeitado e avisa no log', function (?string $secret): void {
    config(['services.abacatepay.webhook_secret' => $secret]);

    Log::shouldReceive('channel')->once()->with('payments')->andReturnSelf();
    Log::shouldReceive('error')->once()->with('[ERRO] webhook recusado: ABACATEPAY_WEBHOOK_SECRET não está configurado');

    $body = ['id' => 'evt_1', 'event' => 'checkout.completed'];

    $this->postJson(abacateWebhookUrl(), $body, abacateWebhookHeaders($body))->assertUnauthorized();

    expect(PaymentWebhookLog::query()->count())->toBe(0);
})->with(['nulo' => [null], 'vazio' => ['']]);

test('approved webhook activates couple site', function (): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::PendingPayment]);
    $plan = Plan::factory()->create(['duration_days' => 365]);
    $payment = Payment::factory()->for($site, 'coupleSite')->for($plan)->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'abacate_test_123',
    ]);

    $body = [
        'event' => 'transparent.completed',
        'data' => [
            'transparent' => [
                'id' => 'abacate_test_123',
                'status' => 'PAID',
            ],
        ],
    ];

    $this->postJson(abacateWebhookUrl(), $body, abacateWebhookHeaders($body))->assertOk();

    expect($payment->refresh()->status)->toBe(PaymentStatus::Approved)
        ->and($site->refresh()->status)->toBe(CoupleSiteStatus::Active);
});

test('pagamento que não vingou só derruba a página sem outro pagamento valendo', function (string $event, ?PaymentStatus $other, int $paidDaysAgo, ?int $duration, CoupleSiteStatus $after): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::Active]);
    $payment = Payment::factory()->for($site, 'coupleSite')->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'cobranca_do_webhook',
    ]);

    if (! is_null($other)) {
        Payment::factory()->for($site, 'coupleSite')->for(Plan::factory()->create(['duration_days' => $duration]))->create([
            'status' => $other,
            'external_payment_id' => 'outra_cobranca',
            'paid_at' => now()->subDays($paidDaysAgo),
        ]);
    }

    // Pagamento aprovado de outra página não segura esta no ar.
    Payment::factory()->create(['status' => PaymentStatus::Approved, 'paid_at' => now()]);

    $body = ['id' => 'evt_1', 'event' => $event, 'data' => ['checkout' => ['id' => 'cobranca_do_webhook', 'status' => str($event)->after('.')->upper()->value()]]];

    $this->postJson(abacateWebhookUrl(), $body, abacateWebhookHeaders($body))->assertOk();

    expect(PaymentWebhookLog::query()->sole()->processed)->toBeTrue()
        ->and($payment->refresh()->status)->not->toBe(PaymentStatus::Pending)
        ->and($site->refresh()->status)->toBe($after);
})->with([
    'expirado, com outro aprovado valendo' => ['checkout.expired', PaymentStatus::Approved, 10, 365, CoupleSiteStatus::Active],
    'cancelado, com outro aprovado valendo' => ['checkout.cancelled', PaymentStatus::Approved, 10, 365, CoupleSiteStatus::Active],
    'cancelado, com outro aprovado sem prazo' => ['checkout.cancelled', PaymentStatus::Approved, 900, null, CoupleSiteStatus::Active],
    'cancelado, com outro aprovado já vencido' => ['checkout.cancelled', PaymentStatus::Approved, 400, 365, CoupleSiteStatus::Expired],
    'expirado, com outro só pendente' => ['checkout.expired', PaymentStatus::Pending, 0, 365, CoupleSiteStatus::Expired],
    'cancelado, sem outro pagamento' => ['checkout.cancelled', null, 0, null, CoupleSiteStatus::Expired],
    'reembolso, mesmo com outro aprovado' => ['checkout.refunded', PaymentStatus::Approved, 10, 365, CoupleSiteStatus::Expired],
]);

test('checkout completed webhook activates couple site', function (): void {
    $site = CoupleSite::factory()->create(['status' => CoupleSiteStatus::PendingPayment]);
    $plan = Plan::factory()->create(['duration_days' => 365]);
    $payment = Payment::factory()->for($site, 'coupleSite')->for($plan)->create([
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'external_payment_id' => 'bill_checkout_123',
    ]);

    $body = [
        'id' => 'evt_checkout_123',
        'event' => 'checkout.completed',
        'data' => [
            'checkout' => [
                'id' => 'bill_checkout_123',
                'status' => 'PAID',
                'methods' => ['CARD'],
            ],
        ],
    ];

    $this->postJson(abacateWebhookUrl(), $body, abacateWebhookHeaders($body))->assertOk();

    expect($payment->refresh()->status)->toBe(PaymentStatus::Approved)
        ->and($site->refresh()->status)->toBe(CoupleSiteStatus::Active);
});

test('every delivery is logged, including duplicates, without reprocessing', function (): void {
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
    $headers = abacateWebhookHeaders($body);

    $this->postJson(abacateWebhookUrl(), $body, $headers)->assertOk();
    $this->postJson(abacateWebhookUrl(), $body, $headers)->assertOk();

    $logs = PaymentWebhookLog::query()->where('event_id', 'evt_dup_1')->orderBy('id')->get();

    expect($logs)->toHaveCount(2)
        ->and($logs[0]->processed)->toBeTrue()
        ->and($logs[1]->processed)->toBeFalse()
        ->and($logs[1]->error_message)->toBeNull()
        ->and($logs[1]->payment_id)->toBe($payment->id)
        ->and($payment->refresh()->status)->toBe(PaymentStatus::Approved);
});

test('a payload the gateway cannot read is still logged', function (): void {
    $this->postJson(abacateWebhookUrl(), ['lixo' => true], abacateWebhookHeaders(['lixo' => true]))
        ->assertUnprocessable();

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

    // Outra página do MESMO usuário já ocupa o endereço desejado — de outro usuário não colide,
    // porque o id do dono abre a URL.
    CoupleSite::factory()->for($user)->create(['slug' => 'aniversario-2026']);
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

test('usuários diferentes podem usar o mesmo endereço', function (): void {
    $ana = User::factory()->create();
    $bia = User::factory()->create();

    $service = resolve(CoupleSiteService::class);

    $daAna = $service->create($ana, new CreateCoupleSiteData(
        type: CoupleSiteType::Couple, title: 'Retrospectiva 2026', peopleNames: ['Ana'], slug: 'retrospectiva-2026', content: [],
    ));

    $daBia = $service->create($bia, new CreateCoupleSiteData(
        type: CoupleSiteType::Couple, title: 'Retrospectiva 2026', peopleNames: ['Bia'], slug: 'retrospectiva-2026', content: [],
    ));

    // O slug se repete de propósito: quem separa as duas páginas é o id do dono na URL.
    expect($daAna->slug)->toBe('retrospectiva-2026')
        ->and($daBia->slug)->toBe('retrospectiva-2026')
        ->and($daAna->publicLink())->not->toBe($daBia->publicLink());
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

    $body = [
        'event' => 'checkout.completed',
        'data' => ['checkout' => ['id' => 'nao-existe', 'status' => 'PAID']],
    ];

    $this->postJson(
        route('webhooks.abacatepay').'?webhookSecret=segredo-de-producao',
        $body,
        abacateWebhookHeaders($body)
    )->assertUnprocessable();

    $log = PaymentWebhookLog::query()->sole();

    expect(json_encode($log->payload))->not->toContain('segredo-de-producao')
        ->and($log->payload)->toHaveKey('event');
});
