<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Models\CoupleSite;
use App\Services\QrCode\GenerateQrCodeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Title('Compartilhar')]
final class ShareCoupleSite extends Component
{
    public CoupleSite $site;

    public string $qrCode = '';

    public function mount(CoupleSite $site, GenerateQrCodeService $qrCodeService): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $this->site = $site->load(['theme', 'photos', 'coverPhoto']);
        $this->qrCode = $this->site->isPubliclyVisible()
            ? $qrCodeService->dataUri($this->site->publicLink())
            : '';
    }

    public function render(): View
    {
        return view('livewire.couple-sites.share-couple-site');
    }
}
