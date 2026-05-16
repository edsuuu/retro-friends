<?php

declare(strict_types=1);

namespace App\Services\Payments\Gateways\AbacatePay;

use App\Contracts\Payments\WebhookGatewayInterface;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Services\Payments\PaymentStatusService;

final readonly class AbacatePayWebhookHandler implements WebhookGatewayInterface
{
    public function __construct(
        private PaymentStatusService $statusService,
    ) {}

    public function gateway(): PaymentGateway
    {
        return PaymentGateway::AbacatePay;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function extractExternalId(array $payload): string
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
    public function extractEventId(array $payload): string
    {
        return $this->stringValue(data_get($payload, 'id', data_get($payload, 'eventId')));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function extractEventType(array $payload): string
    {
        return $this->stringValue(data_get($payload, 'event'), 'webhook.received');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function resolveStatus(array $payload, string $eventType): PaymentStatus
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

        $status = data_get($payload, 'status')
                |> (static fn ($x) => data_get($payload, 'data.transparent.status', $x))
                |> (static fn ($x) => data_get($payload, 'data.checkout.status', $x));

        return $this->statusService->normalize(
            $this->stringValue($status, $eventType)
        );
    }

    private function stringValue(mixed $value, string $fallback = ''): string
    {
        return is_scalar($value) ? (string) $value : $fallback;
    }
}
