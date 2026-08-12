<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class TicketReplied extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly TicketMessage $message) {}

    /**
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $ticket = $this->message->ticket;

        return (new MailMessage)
            ->subject(__('Nova resposta no chamado: :subject', ['subject' => $ticket->subject]))
            ->view('emails.ticket-replied', [
                'ticket' => $ticket,
                'body' => $this->message->body,
                'fromAdmin' => $this->message->from_admin,
                'ticketUrl' => $this->message->from_admin
                    ? route('tickets.show', $ticket)
                    : url('/admin/tickets'),
            ]);
    }
}
