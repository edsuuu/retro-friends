<?php

declare(strict_types=1);

namespace App\Livewire\Client;

use App\Enums\CoupleSiteStatus;
use App\Enums\PaymentStatus;
use App\Models\CoupleSite;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * @property-read LengthAwarePaginator<int, CoupleSite> $sites
 * @property-read int $total
 * @property-read int $active
 * @property-read int $pending
 */
#[Title('Dashboard')]
final class Dashboard extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = 'todas';

    #[Url]
    public string $sort = 'desc';

    public ?int $confirmingDelete = null;

    public ?int $choosingPlanFor = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['todas', 'rascunho', 'pendente', 'ativa', 'paga'], true) ? $filter : 'todas';
        $this->resetPage();
    }

    public function toggleSort(): void
    {
        $this->sort = $this->sort === 'desc' ? 'asc' : 'desc';
        $this->resetPage();
    }

    public function confirmDelete(int $siteId): void
    {
        $this->confirmingDelete = $siteId;
    }

    public function choosePlanFor(int $siteId): void
    {
        $this->choosingPlanFor = $siteId;
    }

    public function deleteSite(int $siteId): void
    {
        $this->confirmingDelete = null;

        $site = CoupleSite::query()
            ->where('user_id', Auth::id())
            ->find($siteId);

        if (is_null($site)) {
            return;
        }

        if ($site->payments()->exists()) {
            $this->addError('delete', 'Esta página tem pagamento registrado e não pode ser excluída.');

            return;
        }

        try {
            $site->delete();
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao excluir a página', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'site_id' => $siteId,
            ]);

            $this->addError('delete', 'Não foi possível excluir a página.');

            return;
        }

        unset($this->sites);

        session()->flash('status', 'Página excluída.');
    }

    /**
     * @return LengthAwarePaginator<int, CoupleSite>
     */
    #[Computed]
    public function sites(): LengthAwarePaginator
    {
        return $this->baseQuery()
            ->when($this->search !== '', fn ($query) => $query->where('title', 'like', '%'.$this->search.'%'))
            ->when($this->filter === 'rascunho', fn ($query) => $query->where('status', CoupleSiteStatus::Draft))
            ->when($this->filter === 'pendente', fn ($query) => $query->where('status', CoupleSiteStatus::PendingPayment))
            ->when($this->filter === 'ativa', fn ($query) => $query->where('status', CoupleSiteStatus::Active))
            ->when($this->filter === 'paga', fn ($query) => $query->whereHas('payments', fn ($payment) => $payment->where('status', PaymentStatus::Approved)))
            ->with(['coverPhoto', 'photos', 'plan'])
            ->orderBy('created_at', $this->sort === 'asc' ? 'asc' : 'desc')
            ->paginate(10);
    }

    /**
     * @return Collection<int, Plan>
     */
    #[Computed]
    public function plans(): Collection
    {
        return Plan::query()->where('is_active', true)->orderBy('price_cents')->get();
    }

    #[Computed]
    public function total(): int
    {
        return $this->baseQuery()->count();
    }

    #[Computed]
    public function active(): int
    {
        return $this->baseQuery()->where('status', CoupleSiteStatus::Active)->count();
    }

    #[Computed]
    public function pending(): int
    {
        return $this->baseQuery()->where('status', CoupleSiteStatus::PendingPayment)->count();
    }

    /**
     * @return HasMany<CoupleSite, User>
     */
    private function baseQuery(): HasMany
    {
        /** @var Authenticatable&User $user */
        $user = Auth::user();

        return $user->coupleSites();
    }

    public function render(): View
    {
        return view('livewire.client.dashboard', [
            'sites' => $this->sites,
            'total' => $this->total,
            'active' => $this->active,
            'pending' => $this->pending,
        ]);
    }
}
