<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

final class LandingController extends Controller
{
    public function __invoke(): Factory|View
    {
        return view('pages.landing', [
            'examples' => $this->examples(),
        ]);
    }

    /**
     * @return array<int, array{tag: string, title: string, image: string, span: string}>
     */
    private function examples(): array
    {
        return [
            [
                'tag' => 'Casal',
                'title' => 'Nossa história de amor',
                'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'span' => 'md:col-span-8',
            ],
            [
                'tag' => 'Amizade',
                'title' => 'Viagem de 10 anos',
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80',
                'span' => 'md:col-span-4 md:row-span-2',
            ],
            [
                'tag' => 'Aniversário',
                'title' => 'Meus 30 anos',
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'span' => 'md:col-span-4',
            ],
            [
                'tag' => 'Retrospectiva',
                'title' => 'Retrospectiva 2026',
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'span' => 'md:col-span-4',
            ],
        ];
    }
}
