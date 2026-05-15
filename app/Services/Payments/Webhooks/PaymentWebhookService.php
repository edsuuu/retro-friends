<?php

declare(strict_types=1);

namespace App\Services\Payments\Webhooks;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Services\CoupleSites\CoupleSiteExpirationService;
use App\Services\CoupleSites\CoupleSitePublicationService;
use App\Services\Payments\PaymentService;
use App\Services\Payments\PaymentStatusService;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

final readonly class PaymentWebhookService
{
    public function __construct(
        private PaymentStatusService $statusService,
        private PaymentService $paymentService,
        private CoupleSitePublicationService $publicationService,
        private CoupleSiteExpirationService $expirationService,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $headers
     */
    public function handle(Request $request, array $payload, array $headers = []): PaymentWebhookLog
    {
        $eventType = $this->stringValue(data_get($payload, 'event'), 'webhook.received');
        $externalId = $this->externalPaymentId($payload);
        $eventId = $this->eventId($payload);

        if ($eventId !== '') {
            $processedLog = PaymentWebhookLog::query()
                ->where('event_id', $eventId)
                ->where('processed', true)
                ->first();

            if ($processedLog instanceof PaymentWebhookLog) {
                return $processedLog;
            }
        }

        $log = PaymentWebhookLog::query()->create([
            'gateway' => PaymentGateway::AbacatePay,
            'event_id' => $eventId ?: null,
            'event_type' => $eventType,
            'external_payment_id' => $externalId ?: null,
            'payload' => $payload,
            'headers' => $headers,
            'processed' => false,
            'received_at' => now(),
        ]);

        try {
            $this->validateRequest($request);

            throw_if($externalId === '', InvalidArgumentException::class, 'Webhook da Abacate Pay sem ID externo de pagamento.');

            $payment = Payment::query()
                ->where('gateway', PaymentGateway::AbacatePay->value)
                ->where('external_payment_id', $externalId)
                ->first();

            throw_unless($payment instanceof Payment, InvalidArgumentException::class, 'Pagamento não localizado para o ID externo informado.');

            $status = $this->statusFromPayload($payload, $eventType);
            $payment = $this->paymentService->updateStatus($payment, $status);

            if ($status === PaymentStatus::Approved) {
                $this->publicationService->activate($payment->coupleSite, $payment->plan);
            }

            if (in_array($status, [PaymentStatus::Expired, PaymentStatus::Cancelled, PaymentStatus::Refunded], true)) {
                $this->expirationService->expire($payment->coupleSite);
            }

            $log->update([
                'payment_id' => $payment->id,
                'status' => $status,
                'processed' => true,
                'processed_at' => now(),
            ]);
        } catch (Throwable $throwable) {
            $log->update([
                'error_message' => $throwable->getMessage(),
                'processed_at' => now(),
            ]);

            throw_if($throwable instanceof InvalidArgumentException, $throwable);
        }

        return $log->refresh();
    }

    private function validateRequest(Request $request): void
    {
        $secret = config('services.abacatepay.webhook_secret');

        if (is_string($secret) && filled($secret) && $request->query('webhookSecret') !== $secret) {
            throw new InvalidArgumentException('Webhook secret inválido.');
        }

        $publicKey = config('services.abacatepay.webhook_public_key');
        $signature = $request->header('X-Webhook-Signature');

        if (! is_string($publicKey) || blank($publicKey) || ! is_string($signature) || blank($signature)) {
            return;
        }

        $expected = base64_encode(hash_hmac('sha256', $request->getContent(), $publicKey, true));

        if (! hash_equals($expected, $signature)) {
            throw new InvalidArgumentException('Assinatura do webhook inválida.');
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function externalPaymentId(array $payload): string
    {
        return $this->stringValue(data_get(
            $payload,
            'data.checkout.id',
            data_get($payload, 'data.transparent.id', data_get($payload, 'data.id', data_get($payload, 'external_payment_id')))
        ));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function statusFromPayload(array $payload, string $eventType): PaymentStatus
    {
        if (in_array($eventType, ['transparent.completed', 'checkout.completed'], true)) {
            return PaymentStatus::Approved;
        }

        if (in_array($eventType, ['transparent.refunded', 'checkout.refunded'], true)) {
            return PaymentStatus::Refunded;
        }

        if (in_array($eventType, ['transparent.disputed', 'transparent.lost', 'checkout.disputed', 'checkout.lost'], true)) {
            return PaymentStatus::Cancelled;
        }

        return $this->statusService->normalize($this->stringValue(
            data_get($payload, 'data.checkout.status', data_get($payload, 'data.transparent.status', data_get($payload, 'status'))),
            $eventType
        ));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function eventId(array $payload): string
    {
        return $this->stringValue(data_get($payload, 'id', data_get($payload, 'eventId')));
    }

    private function stringValue(mixed $value, string $fallback = ''): string
    {
        return is_scalar($value) ? (string) $value : $fallback;
    }
}
