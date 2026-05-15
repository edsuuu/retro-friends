<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use Database\Factories\PaymentWebhookLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property PaymentGateway $gateway
 * @property string|null $event_id
 * @property string $event_type
 * @property string|null $external_payment_id
 * @property int|null $payment_id
 * @property PaymentStatus|null $status
 * @property array<string, mixed>|null $payload
 * @property array<string, mixed>|null $headers
 * @property bool $processed
 * @property string|null $error_message
 * @property Carbon|null $received_at
 * @property Carbon|null $processed_at
 * @property-read Payment|null $payment
 */
#[Fillable([
    'gateway',
    'event_id',
    'event_type',
    'external_payment_id',
    'payment_id',
    'status',
    'payload',
    'headers',
    'processed',
    'error_message',
    'received_at',
    'processed_at',
])]
final class PaymentWebhookLog extends Model
{
    /** @use HasFactory<PaymentWebhookLogFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Payment, $this>
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'gateway' => PaymentGateway::class,
            'status' => PaymentStatus::class,
            'payload' => 'array',
            'headers' => 'array',
            'processed' => 'boolean',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }
}
