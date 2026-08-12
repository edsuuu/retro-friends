<?php

declare(strict_types=1);

namespace App\Services\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\TicketClosed;
use App\Notifications\TicketOpened;
use App\Notifications\TicketReplied;
use App\Services\Tickets\DTO\CreateTicketData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class TicketService
{
    public const string ADMIN_ROLE = 'Administrador';

    public function open(User $user, CreateTicketData $data): Ticket
    {
        $ticket = DB::transaction(function () use ($user, $data): Ticket {
            $ticket = Ticket::query()->create([
                'user_id' => $user->id,
                'subject' => $data->subject,
                'status' => TicketStatus::Open,
            ]);

            $this->writeMessage($ticket, $user, $data->body, false);

            return $ticket;
        });

        $this->notifyAdmins(new TicketOpened($ticket, mb_trim($data->body)));

        return $ticket->refresh();
    }

    /**
     * O chamado fechado é só leitura: quem precisa falar de novo abre outro.
     */
    public function reply(Ticket $ticket, User $author, string $body): TicketMessage
    {
        throw_if($ticket->isClosed(), RuntimeException::class, 'Chamado fechado não aceita resposta.');

        $fromAdmin = $author->hasRole(self::ADMIN_ROLE);

        $message = DB::transaction(function () use ($ticket, $author, $body, $fromAdmin): TicketMessage {
            $message = $this->writeMessage($ticket, $author, $body, $fromAdmin);

            $ticket->update(['status' => $fromAdmin ? TicketStatus::Answered : TicketStatus::Open]);

            return $message;
        });

        if ($fromAdmin) {
            $this->notify($ticket->user, new TicketReplied($message));

            return $message;
        }

        $this->notifyAdmins(new TicketReplied($message));

        return $message;
    }

    public function close(Ticket $ticket): Ticket
    {
        $ticket->update([
            'status' => TicketStatus::Closed,
            'closed_at' => now(),
        ]);

        $this->notify($ticket->user, new TicketClosed($ticket));

        return $ticket->refresh();
    }

    private function writeMessage(Ticket $ticket, User $author, string $body, bool $fromAdmin): TicketMessage
    {
        return $ticket->messages()->create([
            'user_id' => $author->id,
            'from_admin' => $fromAdmin,
            'body' => mb_trim($body),
        ]);
    }

    private function notifyAdmins(TicketOpened|TicketReplied $notification): void
    {
        User::query()->role(self::ADMIN_ROLE)->get()->each(
            fn (User $admin) => $this->notify($admin, $notification)
        );
    }

    /**
     * E-mail que falha não pode derrubar o chamado que já está gravado.
     */
    private function notify(User $user, TicketClosed|TicketOpened|TicketReplied $notification): void
    {
        try {
            $user->notify($notification);
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao avisar sobre o chamado', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'user_id' => $user->id,
            ]);
        }
    }
}
