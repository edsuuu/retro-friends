<?php

declare(strict_types=1);

namespace App\Livewire\Client;

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * @property-read Collection<int, CoupleSite> $sites
 * @property-read int $total
 * @property-read int $active
 * @property-read int $pending
 */
#[Title('Dashboard')]
final class Dashboard extends Component
{
    /**
     * @return Collection<int, CoupleSite>
     */
    #[Computed]
    public function sites(): Collection
    {
        /** @var Authenticatable&User $user */
        $user = Auth::user();

        return $user->coupleSites()
            ->with(['coverPhoto', 'photos'])
            ->latest()
            ->get();
    }

    #[Computed]
    public function total(): int
    {
        return $this->sites->count();
    }

    #[Computed]
    public function active(): int
    {
        return $this->countStatus($this->sites, CoupleSiteStatus::Active);
    }

    #[Computed]
    public function pending(): int
    {
        return $this->countStatus($this->sites, CoupleSiteStatus::PendingPayment);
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

    /**
     * @param  Collection<int, CoupleSite>  $sites
     */
    private function countStatus(Collection $sites, CoupleSiteStatus $status): int
    {
        return $sites->filter(fn ($site): bool => $site->status === $status)->count();
    }
}
