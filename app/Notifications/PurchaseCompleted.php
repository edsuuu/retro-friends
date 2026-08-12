<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Payment;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Date;

final class PurchaseCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Payment $payment) {}

    /**
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Pagamento aprovado — sua página está no ar'))
            ->view('emails.purchase-completed', [
                'user' => $notifiable,
                'rows' => $this->rows(),
                'siteUrl' => $this->payment->coupleSite->publicLink(),
            ]);
    }

    /**
     * @return array<string, string>
     */
    private function rows(): array
    {
        $site = $this->payment->coupleSite;

        $rows = [
            __('Plano') => $this->payment->plan->name,
            __('Valor') => $this->payment->formattedAmount(),
            __('Pago em') => $this->date($this->payment->paid_at, 'd/m/Y H:i'),
            __('Página') => $site->publicLink(),
            __('Válida até') => $this->date($site->expires_at, 'd/m/Y'),
        ];

        return array_filter($rows, fn (?string $value): bool => ! is_null($value) && $value !== '');
    }

    /**
     * Carbon::parse aceita tanto a instância quanto a string: os campos de data do model
     * chegam de um jeito em runtime e do outro na análise estática.
     */
    private function date(DateTimeInterface|string|null $value, string $format): ?string
    {
        return blank($value) ? null : Date::parse($value)->format($format);
    }
}
