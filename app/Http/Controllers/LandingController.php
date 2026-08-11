<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

final class LandingController extends Controller
{
    public function __invoke(): Factory|View
    {
        return view('pages.landing', [
            'examples' => $this->examples(),
            'plans' => $this->plans(),
        ]);
    }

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
}
