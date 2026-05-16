<?php

declare(strict_types=1);

namespace App\Services\Payments\Gateways\AbacatePay;

use App\Contracts\Payments\GatewayClientInterface;
use App\DTOs\Payments\CreatePaymentData;
use App\DTOs\Payments\PaymentResponseData;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Services\Payments\Gateways\AbacatePay\Exceptions\AbacatePayException;
use App\Services\Payments\PaymentStatusService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use function blank;
use function config;
use function is_string;

final readonly class AbacatePayClient implements GatewayClientInterface
{
    public function __construct(
        private PaymentStatusService $statusService,
    ) {}

    /**
     * @throws ConnectionException
     */
    public function createCheckout(CreatePaymentData $data): PaymentResponseData
    {
        if (config('services.abacatepay.fake_without_token')) {
            return new PaymentResponseData(
                gateway: PaymentGateway::AbacatePay,
                status: PaymentStatus::Pending,
                externalPaymentId: 'fake-'.Str::uuid(),
                amountInCents: $data->plan->price_cents,
                checkoutUrl: null,
                paymentMethod: $this->methodForAbacatePay($data->paymentMethod),
                pixCode: null,
                pixQrCodeBase64: null,
                raw: [],
            );
        }

        $productId = config('services.abacatepay.products.'.$data->plan->type->value);

        if (! $productId) {
            throw AbacatePayException::missingConfig('products.'.$data->plan->type->value);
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
                'maxInstallments' => $this->intValue(config('services.abacatepay.max_installments'), 6),
            ];
        }

        $response = $this->client()->post('/checkouts/create', $payload);

        if ($response->failed()) {
            /** @var array<string, mixed>|null $responseBody */
            $responseBody = $response->json();
            $responseBody = is_array($responseBody) ? $responseBody : null;

            $error = data_get($responseBody, 'error');
            $errorMessage = is_scalar($error) && filled((string) $error) ? (string) $error : null;

            throw AbacatePayException::fromApiError($errorMessage, 'Não foi possível criar o checkout na Abacate Pay.');
        }

        /** @var array<string, mixed> $body */
        $body = $response->json();
        $charge = data_get($body, 'data');

        if (! is_array($charge)) {
            throw AbacatePayException::invalidResponse('checkout sem "data" na resposta.');
        }

        /** @var array<string, mixed> $charge */
        return $this->buildResponseData($charge);
    }

    private function client(): PendingRequest
    {
        $this->validateEmptyKeys();

        /** @var string $baseUrl */
        $baseUrl = config('services.abacatepay.base_url');

        /** @var string $token */
        $token = config('services.abacatepay.token');

        return Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->withToken($token);
    }

    private function validateEmptyKeys(): void
    {
        $token = config('services.abacatepay.token');

        if (! is_string($token) || blank($token)) {
            throw AbacatePayException::missingConfig('ABACATEPAY_API_KEY');
        }
    }

    /**
     * @param  array<string, mixed>  $charge
     */
    private function buildResponseData(array $charge): PaymentResponseData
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

    private function methodForAbacatePay(string $method): string
    {
        return match ($method) {
            'credit_card' => 'CARD',
            default => 'PIX',
        };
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
