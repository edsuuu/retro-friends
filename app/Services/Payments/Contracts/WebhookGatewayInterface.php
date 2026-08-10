<?php

declare(strict_types=1);

namespace App\Services\Payments\Contracts;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;

interface WebhookGatewayInterface
{
    /**
     * Retorna o gateway ao qual este handler pertence.
     */
    public function gateway(): PaymentGateway;

    /**
     * Extrai o ID externo do pagamento a partir do payload bruto.
     *
     * @param  array<string, mixed>  $payload
     */
    public function extractExternalId(array $payload): string;

    /**
     * Extrai o ID de idempotência do evento a partir do payload bruto.
     *
     * @param  array<string, mixed>  $payload
     */
    public function extractEventId(array $payload): string;

    /**
     * Extrai o tipo do evento a partir do payload bruto.
     *
     * @param  array<string, mixed>  $payload
     */
    public function extractEventType(array $payload): string;

    /**
     * Resolve o PaymentStatus a partir do payload e do tipo de evento.
     *
     * @param  array<string, mixed>  $payload
     */
    public function resolveStatus(array $payload, string $eventType): PaymentStatus;
}
