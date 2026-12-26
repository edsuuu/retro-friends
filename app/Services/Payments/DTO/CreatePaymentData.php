<?php

declare(strict_types=1);

namespace App\Services\Payments\DTO;

use App\Models\CoupleSite;
use App\Models\Plan;
use App\Models\User;

final readonly class CreatePaymentData
{
    public function __construct(
        public User $buyer,
        public CoupleSite $site,
        public Plan $plan,
        public int $shownPriceCents,
        public string $buyerName,
        public string $buyerEmail,
        public string $paymentMethod = 'pix',
        public bool $savePaymentDetails = false,
    ) {}
}
