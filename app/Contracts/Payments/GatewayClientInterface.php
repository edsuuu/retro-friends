<?php

declare(strict_types=1);

namespace App\Contracts\Payments;

use App\DTOs\Payments\CreatePaymentData;
use App\DTOs\Payments\PaymentResponseData;

interface GatewayClientInterface
{
    public function createCheckout(CreatePaymentData $data): PaymentResponseData;
}
