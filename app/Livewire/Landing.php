<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Plan;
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
     * @return array<int, array{tag: string, title: string, image: string}>
     */
    private function examples(): array
    {
        /** @var array<int, array{tag: string, title: string, image: string}> $examples */
        $examples = (array) config('public_site.landing_examples');

        return $examples;
    }

    public function render(): View
    {
        return view('livewire.landing', [
            'plans' => $this->plans(),
            'examples' => $this->examples(),
        ]);
    }
}
