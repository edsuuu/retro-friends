<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentWebhookLog>
 */
final class PaymentWebhookLogFactory extends Factory
{
    protected $model = PaymentWebhookLog::class;

    public function definition(): array
    {
        return [
            'gateway' => PaymentGateway::AbacatePay,
            'event_id' => 'evt_'.fake()->uuid(),
            'event_type' => 'checkout.completed',
            'external_payment_id' => fake()->uuid(),
            'payment_id' => Payment::factory(),
            'status' => PaymentStatus::Pending,
            'payload' => ['id' => fake()->uuid()],
            'headers' => ['x-test' => '1'],
            'processed' => false,
            'received_at' => now(),
        ];
    }
}
