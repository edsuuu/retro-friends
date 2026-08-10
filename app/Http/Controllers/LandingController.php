<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CoupleSiteType;
use App\Models\Plan;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

final class LandingController extends Controller
{
    public function __invoke(): Factory|View
    {
        return view('pages.landing', [
            'examples' => $this->examples(),
            'plans' => Plan::query()->where('is_active', true)->orderBy('price_cents')->limit(3)->get(),
        ]);
    }

    /**
     * @return array<int, array{tag: string, title: string, description: string, image: string}>
     */
    private function examples(): array
    {
        return [
            [
                'tag' => CoupleSiteType::Couple->label(),
                'title' => 'Ana & Gabriel',
                'description' => 'Contador desde o primeiro encontro, galeria e linha do tempo do casal.',
                'image' => CoupleSiteType::Couple->fallbackImage(),
            ],
            [
                'tag' => CoupleSiteType::Friendship->label(),
                'title' => 'Melhores amigos',
                'description' => 'Dez anos de viagens e histórias reunidos em um álbum só.',
                'image' => CoupleSiteType::Friendship->fallbackImage(),
            ],
            [
                'tag' => CoupleSiteType::Birthday->label(),
                'title' => '30 anos da Julia',
                'description' => 'Mensagens, fotos e a trajetória de quem está fazendo aniversário.',
                'image' => CoupleSiteType::Birthday->fallbackImage(),
            ],
            [
                'tag' => CoupleSiteType::Retrospective->label(),
                'title' => 'Retrospectiva 2026',
                'description' => 'O balanço do ano em capítulos, com o que mudou e o que ficou.',
                'image' => CoupleSiteType::Retrospective->fallbackImage(),
            ],
        ];
    }
}
