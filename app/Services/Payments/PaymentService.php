<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\DTOs\Payments\CreatePaymentData;
use App\DTOs\Payments\PaymentResponseData;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

final readonly class PaymentService
{
    public function __construct(
        private PaymentStatusService $statusService,
    ) {}

    public function createPayment(CreatePaymentData $data): Payment
    {
        $response = $this->createAbacateCheckout($data);

        return Payment::query()->create([
            'user_id' => $data->buyer->id,
            'couple_site_id' => $data->site->id,
            'plan_id' => $data->plan->id,
            'gateway' => PaymentGateway::AbacatePay,
            'status' => $response->status,
            'amount_cents' => $response->amountInCents,
            'external_payment_id' => $response->externalPaymentId,
            'checkout_url' => $response->checkoutUrl,
            'payment_method' => $response->paymentMethod,
            'save_payment_method' => $data->savePaymentDetails,
            'pix_code' => $response->pixCode,
            'pix_qr_code_base64' => $response->pixQrCodeBase64,
        ]);
    }

    public function updateStatus(Payment $payment, PaymentStatus $status): Payment
    {
        $payment->update([
            'status' => $status,
            'paid_at' => $status === PaymentStatus::Approved ? now() : $payment->paid_at,
        ]);

        return $payment->refresh();
    }

    private function createAbacateCheckout(CreatePaymentData $data): PaymentResponseData
    {
        $token = config('services.abacatepay.token');

        if (! is_string($token) || blank($token)) {
            if (! (bool) config('services.abacatepay.fake_without_token', true)) {
                throw new RuntimeException('Configure ABACATEPAY_API_KEY para criar cobranças reais.');
            }

            return $this->fakeAbacateCheckout($data);
        }

        $productId = config("services.abacatepay.products.{$data->plan->type->value}");

        if (! $productId) {
            throw new RuntimeException("ID do produto AbacatePay não configurado para o plano: {$data->plan->type->value}");
        }

        $method = $this->methodForAbacatePay($data->paymentMethod);
        $paymentId = (string) Str::uuid();

        $payload = [
            'items' => [
                [
                    'id' => $productId,
                    'quantity' => 1,
                ],
            ],
            'externalId' => 'site-'.$data->site->id.'-payment-'.$paymentId,
            'methods' => [$method],
            'returnUrl' => route('pages.preview', $data->site),
            'completionUrl' => route('client.payments'),
            'metadata' => [
                'payment_uuid' => $paymentId,
                'site_id' => $data->site->id,
                'plan_id' => $data->plan->id,
                'buyer_name' => $data->buyerName,
                'buyer_email' => $data->buyerEmail,
                'selected_method' => $data->paymentMethod,
                'save_payment_details' => $data->savePaymentDetails,
            ],
        ];

        if ($method === 'CARD') {
            $payload['card'] = [
                'maxInstallments' => (int) config('services.abacatepay.max_installments', 6),
            ];
        }

        $response = Http::baseUrl($this->stringValue(config('services.abacatepay.base_url'), 'https://api.abacatepay.com/v2'))
            ->acceptJson()
            ->asJson()
            ->withToken($token)
            ->post('/checkouts/create', $payload);

        if ($response->failed()) {
            throw new RuntimeException($this->abacateErrorMessage($response->json(), 'Não foi possível criar o checkout na Abacate Pay.'));
        }

        /** @var array<string, mixed> $body */
        $body = $response->json();
        $charge = data_get($body, 'data');

        if (! is_array($charge)) {
            throw new RuntimeException('A Abacate Pay retornou uma resposta inválida para o checkout.');
        }

        /** @var array<string, mixed> $charge */
        return $this->responseFromCharge($charge);
    }

    /**
     * @param  array<string, mixed>  $charge
     */
    private function responseFromCharge(array $charge): PaymentResponseData
    {
        return new PaymentResponseData(
            gateway: PaymentGateway::AbacatePay,
            status: $this->statusService->normalize($this->stringValue(data_get($charge, 'status'))),
            externalPaymentId: $this->stringValue(data_get($charge, 'id')),
            amountInCents: $this->intValue(data_get($charge, 'amount'), 0),
            checkoutUrl: $this->nullableString(data_get($charge, 'url')),
            paymentMethod: $this->nullableString(data_get($charge, 'methods.0')),
            pixCode: $this->nullableString(data_get($charge, 'brCode')),
            pixQrCodeBase64: $this->nullableString(data_get($charge, 'brCodeBase64')),
            raw: $charge,
        );
    }

    private function fakeAbacateCheckout(CreatePaymentData $data): PaymentResponseData
    {
        $externalId = 'abacate_fake_'.Str::uuid()->toString();
        $method = $this->methodForAbacatePay($data->paymentMethod);

        return new PaymentResponseData(
            gateway: PaymentGateway::AbacatePay,
            status: PaymentStatus::Pending,
            externalPaymentId: $externalId,
            amountInCents: $data->plan->price_cents,
            checkoutUrl: route('client.payments'),
            paymentMethod: $method,
            pixCode: $method === 'PIX' ? '00020101021226870014BR.GOV.BCB.PIX2565pix.abacatepay.local/'.$externalId.'5204000053039865802BR5908Eternize6009SAO PAULO62070503***6304ABCD' : null,
            pixQrCodeBase64: null,
            raw: [
                'id' => $externalId,
                'status' => 'PENDING',
                'amount' => $data->plan->price_cents,
                'methods' => [$method],
                'devMode' => true,
            ],
        );
    }

    private function methodForAbacatePay(string $method): string
    {
        return match ($method) {
            'credit_card' => 'CARD',
            default => 'PIX',
        };
    }

    /**
     * @param  array<string, mixed>|null  $body
     */
    private function abacateErrorMessage(?array $body, string $fallback): string
    {
        $error = data_get($body, 'error');

        return is_scalar($error) && filled((string) $error) ? (string) $error : $fallback;
    }

    private function stringValue(mixed $value, string $fallback = ''): string
    {
        return is_scalar($value) ? (string) $value : $fallback;
    }

    private function nullableString(mixed $value): ?string
    {
        return is_scalar($value) && filled((string) $value) ? (string) $value : null;
    }

    private function intValue(mixed $value, int $fallback): int
    {
        return is_numeric($value) ? (int) $value : $fallback;
    }
}
