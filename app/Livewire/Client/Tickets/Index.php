<?php

declare(strict_types=1);

namespace App\Livewire\Client\Tickets;

use App\Models\Ticket;
use App\Models\User;
use App\Services\Tickets\DTO\CreateTicketData;
use App\Services\Tickets\TicketService;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

/**
 * @property-read Collection<int, Ticket> $tickets
 */
#[Title('Ajuda')]
final class Index extends Component
{
    public bool $creating = false;

    public string $subject = '';

    public string $body = '';

    public function startTicket(): void
    {
        $this->reset('subject', 'body');
        $this->resetValidation();
        $this->creating = true;
    }

    public function cancelTicket(): void
    {
        $this->reset('subject', 'body', 'creating');
        $this->resetValidation();
    }

    public function create(TicketService $ticketService): void
    {
        $this->validate([
            'subject' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $user = Auth::user();

        if (! $user instanceof User) {
            return;
        }

        try {
            $ticket = $ticketService->open($user, new CreateTicketData(
                subject: $this->subject,
                body: $this->body,
            ));
        } catch (Throwable $exception) {
            Log::channel('daily')->error('[ERRO] falha ao abrir o chamado', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'user_id' => $user->id,
            ]);

            Flux::toast(variant: 'danger', text: __('Não foi possível abrir o chamado. Tente de novo.'));

            return;
        }

        $this->cancelTicket();

        $this->redirectRoute('tickets.show', $ticket, navigate: true);
    }

    /**
     * @return Collection<int, Ticket>
     */
    #[Computed]
    public function tickets(): Collection
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return new Collection;
        }

        return $user->tickets()->withCount('messages')->latest()->get();
    }

    public function render(): View
    {
        return view('livewire.client.tickets.index', [
            'tickets' => $this->tickets,
        ]);
    }
}
