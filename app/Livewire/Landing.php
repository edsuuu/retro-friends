<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\Plan;
use App\Models\SiteContent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Retro Friends')]
final class Landing extends Component
{
    /**
     * @return Collection<int, Plan>
     */
    private function plans(): Collection
    {
        return Plan::query()->where('is_active', true)->orderBy('price_cents')->limit(3)->get();
    }

    /**
     * @return array<int, array{label: string, url: string, image: string}>
     */
    private function types(): array
    {
        return array_map(fn (CoupleSiteType $type): array => [
            'label' => $type->label(),
            'url' => route('templates.index').'#'.$type->value,
            'image' => config()->string('public_site.photos.'.$type->value.'.0'),
        ], CoupleSiteType::cases());
    }

    public function render(): View
    {
        return view('livewire.landing', [
            'content' => SiteContent::value('landing'),
            'example' => CoupleSite::example(CoupleSiteType::Couple, 'polaroid'),
            'types' => $this->types(),
            'plans' => $this->plans(),
        ]);
    }
}
