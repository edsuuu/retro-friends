<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use App\Models\UserIpLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Date;

final class NewLoginDetected extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly UserIpLog $log) {}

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
            ->subject(__('Novo acesso à sua conta :app', ['app' => config()->string('app.name')]))
            ->view('emails.new-login', [
                'user' => $notifiable,
                'rows' => $this->rows(),
                'profileUrl' => route('security.edit'),
            ]);
    }

    /**
     * País e cidade vêm do Cloudflare e podem faltar: linha vazia no e-mail só gera dúvida.
     *
     * @return array<string, string|int|null>
     */
    private function rows(): array
    {
        $rows = [
            __('Data') => Date::parse($this->log->last_seen_at)->format('d/m/Y H:i'),
            __('IP') => $this->log->ip,
            __('Navegador') => $this->log->browser,
            __('Plataforma') => $this->log->platform,
            __('Dispositivo') => $this->log->device,
            __('País') => $this->log->country,
        ];

        return array_filter($rows, fn (string|int|null $value): bool => ! is_null($value) && $value !== '');
    }
}
