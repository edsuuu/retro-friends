<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
final class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'couple_site_id' => CoupleSite::factory(),
            'plan_id' => Plan::factory(),
            'gateway' => PaymentGateway::AbacatePay,
            'status' => PaymentStatus::Pending,
            'amount_cents' => 9700,
            'external_payment_id' => 'bill_'.Str::uuid()->toString(),
            'checkout_url' => null,
            'payment_method' => 'PIX',
            'save_payment_method' => false,
        ];
    }
}
