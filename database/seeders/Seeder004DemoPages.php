<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\User;
use App\Services\Media\CoupleSitePhotoService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

final class Seeder004DemoPages extends Seeder
{
    public function run(CoupleSitePhotoService $photoService): void
    {
        /** @var User $demo */
        $demo = User::query()->updateOrCreate(['email' => 'test@example.com'], [
            'name' => 'Usuário de Teste',
            'password' => Hash::make('123'),
            'email_verified_at' => now(),
        ]);

        $demo->assignRole('Cliente');

        $pages = [
            [
                'slug' => 'ana-gabriel',
                'type' => CoupleSiteType::Couple,
                'title' => 'Ana & Gabriel',
                'people_names' => ['Ana', 'Gabriel'],
                'main_date' => '2023-02-14',
                'message' => 'Uma história construída com cuidado, presença e muitos detalhes pequenos.',
                'music_url' => 'https://example.com/musica-casal',
            ],
            [
                'slug' => 'melhores-amigos',
                'type' => CoupleSiteType::Friendship,
                'title' => 'Melhores Amigos',
                'people_names' => ['João', 'Maria', 'Pedro'],
                'main_date' => '2014-07-20',
                'message' => 'Risos, viagens e anos de amizade que continuam rendendo histórias.',
                'music_url' => 'https://example.com/musica-amizade',
            ],
            [
                'slug' => 'julia-30-anos',
                'type' => CoupleSiteType::Birthday,
                'title' => '30 anos da Julia',
                'people_names' => ['Julia'],
                'main_date' => '2024-11-03',
                'message' => 'Trinta anos para celebrar, registrar e guardar em um lugar bonito.',
                'music_url' => 'https://example.com/musica-aniversario',
            ],
            [
                'slug' => 'retrospectiva-2026',
                'type' => CoupleSiteType::Retrospective,
                'title' => 'Retrospectiva 2026',
                'people_names' => ['Equipe', 'Amigos'],
                'main_date' => '2026-01-01',
                'message' => 'Os capítulos mais marcantes do ano organizados em uma linha do tempo.',
                'music_url' => 'https://example.com/musica-retrospectiva',
            ],
        ];

        foreach ($pages as $page) {
            $site = CoupleSite::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'user_id' => $demo->id,
                    'type' => $page['type'],
                    'title' => $page['title'],
                    'people_names' => $page['people_names'],
                    'main_date' => $page['main_date'],
                    'message' => $page['message'],
                    'status' => CoupleSiteStatus::Active,
                    'public_url' => CoupleSite::publicUrlFor($demo->id, $page['slug']),
                    'published_at' => now(),
                    'music_url' => $page['music_url'],
                ]
            );

            $this->seedPhotos($photoService, $site, $page['slug']);
        }
    }

    private function seedPhotos(CoupleSitePhotoService $photoService, CoupleSite $site, string $slug): void
    {
        $photoService->store($site, UploadedFile::fake()->image($slug.'-cover.jpg', 1400, 900), 0, true);
        $photoService->store($site, UploadedFile::fake()->image($slug.'-01.jpg', 1200, 800), 1, false);
        $photoService->store($site, UploadedFile::fake()->image($slug.'-02.jpg', 1200, 800), 2, false);
    }
}
