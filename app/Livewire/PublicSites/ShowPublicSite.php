<?php

declare(strict_types=1);

namespace App\Livewire\PublicSites;

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Component;

final class ShowPublicSite extends Component
{
    public CoupleSite $site;

    public function mount(string $userId, string $slug): void
    {
        $this->site = CoupleSite::query()
            ->with(['photos', 'coverPhoto', 'files'])
            ->where('user_id', $userId)
            ->where('slug', $slug)
            ->where('status', CoupleSiteStatus::Active->value)
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>', now()))
            ->firstOrFail();
    }

    public function render(): View
    {
        return view('livewire.public-sites.show-public-site', [
            'cover' => $this->site->ownCoverUrl(),
            'description' => Str::limit(Str::squish($this->site->message ?: $this->site->typeCopy('message')), 160),
        ]);
    }
}
