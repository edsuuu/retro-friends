<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property int $user_id
 * @property int $couple_site_id
 * @property int $plan_id
 * @property PaymentGateway $gateway
 * @property PaymentStatus $status
 * @property int $amount_cents
 * @property string|null $external_payment_id
 * @property string|null $checkout_url
 * @property string|null $payment_method
 * @property bool $save_payment_method
 * @property string|null $pix_code
 * @property string|null $pix_qr_code_base64
 * @property Carbon|null $paid_at
 * @property Carbon|null $expires_at
 * @property-read User $user
 * @property-read CoupleSite $coupleSite
 * @property-read Plan $plan
 * @property-read Collection<int, PaymentWebhookLog> $webhookLogs
 */
#[Fillable([
    'user_id',
    'couple_site_id',
    'plan_id',
    'gateway',
    'status',
    'amount_cents',
    'external_payment_id',
    'checkout_url',
    'payment_method',
    'save_payment_method',
    'pix_code',
    'pix_qr_code_base64',
    'paid_at',
    'expires_at',
])]
final class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<CoupleSite, $this>
     */
    public function coupleSite(): BelongsTo
    {
        return $this->belongsTo(CoupleSite::class);
    }

    /**
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * @return HasMany<PaymentWebhookLog, $this>
     */
    public function webhookLogs(): HasMany
    {
        return $this->hasMany(PaymentWebhookLog::class);
    }

    public function formattedAmount(): string
    {
        return 'R$ '.number_format($this->amount_cents / 100, 2, ',', '.');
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
            'save_payment_method' => 'boolean',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
