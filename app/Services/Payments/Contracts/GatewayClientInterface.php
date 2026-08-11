<?php

declare(strict_types=1);

namespace App\Services\Payments\Contracts;

use App\Services\Payments\DTO\CreatePaymentData;
use App\Services\Payments\DTO\PaymentResponseData;

interface GatewayClientInterface
{
    public function createCheckout(CreatePaymentData $data): PaymentResponseData;
}
