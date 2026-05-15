<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Enums\PaymentStatus;

final class PaymentStatusService
{
    public function normalize(?string $status): PaymentStatus
    {
        return match (mb_strtolower((string) $status)) {
            'approved', 'paid', 'succeeded', 'success', 'completed', 'payment.succeeded', 'checkout.completed', 'transparent.completed' => PaymentStatus::Approved,
            'rejected', 'refused', 'failed', 'payment.failed' => PaymentStatus::Refused,
            'expired' => PaymentStatus::Expired,
            'refunded', 'charge.refunded', 'checkout.refunded', 'transparent.refunded' => PaymentStatus::Refunded,
            'cancelled', 'canceled', 'lost', 'disputed', 'checkout.lost', 'checkout.disputed', 'transparent.lost', 'transparent.disputed' => PaymentStatus::Cancelled,
            default => PaymentStatus::Pending,
        };
    }
}
