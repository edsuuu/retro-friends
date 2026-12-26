<?php

declare(strict_types=1);

namespace App\Services\Payments\Webhooks;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use App\Notifications\PurchaseCompleted;
use App\Services\CoupleSites\CoupleSiteExpirationService;
use App\Services\CoupleSites\CoupleSitePublicationService;
use App\Services\Payments\Contracts\WebhookGatewayInterface;
use App\Services\Payments\PaymentService;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

final readonly class PaymentWebhookService
{
    public function __construct(
        private WebhookGatewayInterface $handler,
        private PaymentService $paymentService,
        private CoupleSitePublicationService $publicationService,
        private CoupleSiteExpirationService $expirationService,
    ) {}

    /**
     * A linha do log nasce antes de qualquer leitura do payload: interpretar é trabalho do
     * gateway e pode falhar, mas a requisição precisa estar no banco de qualquer jeito.
     * Reentrega do mesmo evento também fica registrada, sem reprocessar — o par se identifica
     * pelo event_id em comum, e a linha que trabalhou é a única com processed = true.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $headers
     */
    public function handle(array $payload, array $headers = []): PaymentWebhookLog
    {
        $log = PaymentWebhookLog::query()->create([
            'gateway' => $this->handler->gateway(),
            'payload' => $payload,
            'headers' => $headers,
            'processed' => false,
            'received_at' => now(),
        ]);

        try {
            $eventType = $this->handler->extractEventType($payload);
            $externalId = $this->handler->extractExternalId($payload);
            $eventId = $this->handler->extractEventId($payload);

            $log->update([
                'event_id' => $eventId ?: null,
                'event_type' => $eventType,
                'external_payment_id' => $externalId ?: null,
            ]);

            $original = $eventId === '' ? null : $this->processedLogFor($eventId);

            if ($original instanceof PaymentWebhookLog) {
                $log->update([
                    'payment_id' => $original->payment_id,
                    'status' => $original->status,
                    'processed_at' => now(),
                ]);

                Log::channel('payments')->info('[INFO] webhook duplicado, nada reprocessado', [
                    'log_id' => $log->id,
                    'event_id' => $eventId,
                    'original_log_id' => $original->id,
                ]);

                return $log->refresh();
            }

            $status = $this->handler->resolveStatus($payload, $eventType);

            $log->update([
                'status' => $status,
            ]);

            throw_if($externalId === '', InvalidArgumentException::class, 'Webhook sem ID externo de pagamento.');

            $payment = Payment::query()
                ->where('gateway', $this->handler->gateway()->value)
                ->where('external_payment_id', $externalId)
                ->first();

            throw_unless($payment instanceof Payment, InvalidArgumentException::class, 'Pagamento não localizado para o ID externo informado.');

            $payment = $this->paymentService->updateStatus($payment, $status);

            if ($status === PaymentStatus::Approved) {
                $this->publicationService->activate($payment->coupleSite, $payment->plan);

                $payment->user->notify(new PurchaseCompleted($payment->refresh()));
            }

            $abandoned = in_array($status, [PaymentStatus::Expired, PaymentStatus::Cancelled], true);

            if ($status === PaymentStatus::Refunded || ($abandoned && ! $this->hasOtherValidPayment($payment))) {
                $this->expirationService->expire($payment->coupleSite);
            }

            $log->update([
                'payment_id' => $payment->id,
                'status' => $status,
                'processed' => true,
                'processed_at' => now(),
            ]);

            Log::channel('payments')->info('[INFO] webhook processado', [
                'log_id' => $log->id,
                'event_type' => $eventType,
                'event_id' => $eventId,
                'external_payment_id' => $externalId,
                'payment_id' => $payment->id,
                'status' => $status->value,
            ]);
        } catch (Throwable $throwable) {
            $log->update([
                'error_message' => $throwable->getMessage(),
                'processed_at' => now(),
            ]);

            Log::channel('payments')->error('[ERRO] falha ao processar o webhook', [
                'log_id' => $log->id,
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'payload' => $payload,
            ]);

            throw_if($throwable instanceof InvalidArgumentException, $throwable);
        }

        return $log->refresh();
    }

    /**
     * Uma cobrança esquecida vence depois que outra já publicou a página: a que foi paga segura a
     * página no ar até o fim do prazo do plano dela.
     */
    private function hasOtherValidPayment(Payment $payment): bool
    {
        return $payment->coupleSite->payments()
            ->with('plan')
            ->whereKeyNot($payment->id)
            ->where('status', PaymentStatus::Approved)
            ->get()
            ->contains(fn (Payment $other): bool => ! $other->plan->duration_days
                || $other->paid_at?->addDays($other->plan->duration_days)->isFuture() === true);
    }

    private function processedLogFor(string $eventId): ?PaymentWebhookLog
    {
        return PaymentWebhookLog::query()
            ->where('event_id', $eventId)
            ->where('processed', true)
            ->first();
    }
}
