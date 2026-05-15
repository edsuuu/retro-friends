<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Models\CoupleSite;
use App\Models\Plan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Title('Prévia')]
final class PreviewCoupleSite extends Component
{
    public CoupleSite $site;

    public function mount(CoupleSite $site): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $this->site = $site->load(['theme', 'photos', 'coverPhoto']);
    }

    public function render(): View
    {
        return view('livewire.couple-sites.preview-couple-site', [
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_cents')->get(),
        ]);
    }
}
