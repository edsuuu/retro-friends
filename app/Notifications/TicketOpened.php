<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class TicketOpened extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Ticket $ticket, private readonly string $body) {}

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
            ->subject(__('Novo chamado: :subject', ['subject' => $this->ticket->subject]))
            ->view('emails.ticket-opened', [
                'ticket' => $this->ticket,
                'body' => $this->body,
                'panelUrl' => url('/admin/tickets'),
            ]);
    }
}
