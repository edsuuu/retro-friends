<?php

declare(strict_types=1);

namespace App\Services\Payments\Webhooks;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Services\CoupleSites\CoupleSiteExpirationService;
use App\Services\CoupleSites\CoupleSitePublicationService;
use App\Services\Payments\Contracts\WebhookGatewayInterface;
use App\Services\Payments\PaymentService;
use InvalidArgumentException;
use Throwable;

final readonly class PaymentWebhookService
{
    public function __construct(
        private WebhookGatewayInterface $handler,
        private PaymentService $paymentService,
        private CoupleSitePublicationService $publicationService,
        private CoupleSiteExpirationService $expirationService,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $headers
     */
    public function handle(array $payload, array $headers = []): PaymentWebhookLog
    {
        $eventType = $this->handler->extractEventType($payload);
        $externalId = $this->handler->extractExternalId($payload);
        $eventId = $this->handler->extractEventId($payload);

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
            'gateway' => $this->handler->gateway(),
            'event_id' => $eventId ?: null,
            'event_type' => $eventType,
            'external_payment_id' => $externalId ?: null,
            'payload' => $payload,
            'headers' => $headers,
            'processed' => false,
            'received_at' => now(),
        ]);

        try {
            $status = $this->handler->resolveStatus($payload, $eventType);

            $log->update([
                'status' => $status,
            ]);

            throw_if($externalId === '', InvalidArgumentException::class, 'Webhook sem ID externo de pagamento.');

            $payment = Payment::query()
                ->where('gateway', $this->handler->gateway()->value)
                ->where('external_payment_id', $externalId)
                ->first();

            throw_unless($payment instanceof Payment, InvalidArgumentException::class, 'Pagamento não localizado para o ID externo informado.');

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
}
