<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Models\CoupleSite;
use chillerlan\QRCode\QRCode;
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

    public function mount(CoupleSite $site): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $this->site = $site->load(['theme', 'photos', 'coverPhoto']);

        if ($this->site->isPubliclyVisible()) {
            $rendered = (new QRCode)->render($this->site->publicLink());
            $this->qrCode = is_string($rendered) ? $rendered : '';
        }
    }

    public function render(): View
    {
        return view('livewire.couple-sites.share-couple-site');
    }
}
