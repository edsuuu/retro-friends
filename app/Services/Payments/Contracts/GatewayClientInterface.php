<?php

declare(strict_types=1);

namespace App\Services\Payments\Contracts;

use App\Services\Payments\DTOs\CreatePaymentData;
use App\Services\Payments\DTOs\PaymentResponseData;

interface GatewayClientInterface
{
    public function createCheckout(CreatePaymentData $data): PaymentResponseData;
}
