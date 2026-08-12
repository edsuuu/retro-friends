<?php

declare(strict_types=1);

namespace App\Livewire\Client\Tickets;

use App\Models\Ticket;
use App\Models\User;
use App\Services\Tickets\TicketService;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

#[Title('Chamado')]
final class Show extends Component
{
    public Ticket $ticket;

    public string $body = '';

    public function mount(Ticket $ticket): void
    {
        throw_if($ticket->user_id !== Auth::id(), NotFoundHttpException::class);

        $this->ticket = $ticket;
    }

    public function reply(TicketService $ticketService): void
    {
        $this->validate(['body' => ['required', 'string', 'max:5000']]);

        $user = Auth::user();

        if (! $user instanceof User || $this->ticket->isClosed()) {
            return;
        }

        try {
            $ticketService->reply($this->ticket, $user, $this->body);
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao responder o chamado', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'ticket_id' => $this->ticket->id,
                'user_id' => $user->id,
            ]);

            Flux::toast(variant: 'danger', text: __('Não foi possível enviar sua resposta. Tente de novo.'));

            return;
        }

        $this->reset('body');
        $this->ticket->refresh();
    }

    public function render(): View
    {
        return view('livewire.client.tickets.show', [
            'ticket' => $this->ticket,
            'messages' => $this->ticket->messages()->with('user')->get(),
        ]);
    }
}
