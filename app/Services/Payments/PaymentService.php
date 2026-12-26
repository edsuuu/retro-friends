<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\Payments\Contracts\GatewayClientInterface;
use App\Services\Payments\DTO\CreatePaymentData;
use App\Services\Payments\Exceptions\PlanSaleException;

final readonly class PaymentService
{
    public function __construct(
        private GatewayClientInterface $gateway,
    ) {}

    /**
     * O plano é relido aqui: preço, estado e produto saem da mesma leitura, e é esse produto que o gateway cobra.
     *
     * @throws PlanSaleException
     */
    public function createPayment(CreatePaymentData $data): Payment
    {
        $data->plan->refresh();

        if ($data->plan->isOffSale()) {
            throw PlanSaleException::offSale();
        }

        if ($data->plan->price_cents !== $data->shownPriceCents) {
            throw PlanSaleException::priceChanged();
        }

        $response = $this->gateway->createCheckout($data);

        return Payment::query()->create([
            'user_id' => $data->buyer->id,
            'couple_site_id' => $data->site->id,
            'plan_id' => $data->plan->id,
            'gateway' => $response->gateway,
            'status' => $response->status,
            'amount_cents' => $response->amountInCents,
            'external_payment_id' => $response->externalPaymentId,
            'checkout_url' => $response->checkoutUrl,
            'payment_method' => $response->paymentMethod,
            'save_payment_method' => $data->savePaymentDetails,
            'pix_code' => $response->pixCode,
            'pix_qr_code_base64' => $response->pixQrCodeBase64,
        ]);
    }

    public function updateStatus(Payment $payment, PaymentStatus $status): Payment
    {
        $payment->update([
            'status' => $status,
            'paid_at' => $status === PaymentStatus::Approved ? now() : $payment->paid_at,
        ]);

        return $payment->refresh();
    }
}
