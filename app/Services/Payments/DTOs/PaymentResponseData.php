<?php

declare(strict_types=1);

namespace App\Services\Payments\DTOs;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;

final readonly class PaymentResponseData
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public PaymentGateway $gateway,
        public PaymentStatus $status,
        public string $externalPaymentId,
        public int $amountInCents,
        public ?string $checkoutUrl = null,
        public ?string $paymentMethod = null,
        public ?string $pixCode = null,
        public ?string $pixQrCodeBase64 = null,
        public array $raw = [],
    ) {}
}
