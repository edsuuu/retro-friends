<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Models\CoupleSite;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property-read Collection<int, Plan> $plans
 */
#[Title('Prévia')]
final class PreviewCoupleSite extends Component
{
    public CoupleSite $site;

    public function mount(CoupleSite $site): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $this->site = $site->load(['photos', 'coverPhoto']);
    }

    /**
     * @return Collection<int, Plan>
     */
    #[Computed]
    public function plans(): Collection
    {
        return Plan::query()
            ->where('is_active', true)
            ->where('sync_status', Plan::SYNC_STATUS_SYNCED)
            ->whereNotNull('external_product_id')
            ->orderBy('price_cents')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.couple-sites.preview-couple-site', [
            'plans' => $this->plans,
        ]);
    }
}
