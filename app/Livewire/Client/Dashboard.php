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
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
final class Dashboard extends Component
{
    public function render(): View
    {
        /** @var Authenticatable&User $user */
        $user = Auth::user();
        /** @var Collection<int, CoupleSite> $sites */
        $sites = $user->coupleSites()
            ->with(['theme', 'coverPhoto', 'photos'])
            ->latest()
            ->get();

        return view('livewire.client.dashboard', [
            'sites' => $sites,
            'total' => $sites->count(),
            'active' => $this->countStatus($sites, CoupleSiteStatus::Active),
            'pending' => $this->countStatus($sites, CoupleSiteStatus::PendingPayment),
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
