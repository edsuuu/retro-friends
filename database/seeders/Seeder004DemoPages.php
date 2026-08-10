<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\File;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

final class Seeder004DemoPages extends Seeder
{
    public function run(FileService $fileService): void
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
                'main_date' => '1995-11-03',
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
                    'published_at' => now(),
                    'music_url' => $page['music_url'],
                ]
            );

            $this->seedPhotos($fileService, $demo, $site, $page['slug']);
        }
    }

    private function seedPhotos(FileService $fileService, User $owner, CoupleSite $site, string $slug): void
    {
        if ($site->photos()->exists()) {
            return;
        }

        try {
            foreach ([0, 1, 2] as $index) {
                $fileService->upload(
                    $this->fixture($site->type, $index),
                    $owner->id,
                    $site,
                    File::COLLECTION_GALLERY,
                    $index,
                    $index === 0,
                );
            }
        } catch (Throwable $throwable) {
            Log::channel('daily')->warning('[WARN] seed sem fotos: storage indisponível', [
                'message' => $throwable->getMessage(),
                'slug' => $slug,
            ]);

            $this->command->warn(sprintf('Sem storage: página "%s" foi criada sem fotos.', $slug));
        }
    }

    /**
     * Fixtures do Unsplash (licença livre) versionadas em database/seeders/fixtures.
     * Copiamos para um temporário porque UploadedFile move o arquivo de origem.
     */
    private function fixture(CoupleSiteType $type, int $index): UploadedFile
    {
        $name = sprintf('%s-%d.jpg', $type->value, $index + 1);
        $source = database_path('seeders/fixtures/'.$name);

        throw_unless(is_file($source), RuntimeException::class, 'Fixture ausente: '.$name);

        $temporary = tempnam(sys_get_temp_dir(), 'seed').'.jpg';
        copy($source, $temporary);

        return new UploadedFile($temporary, $name, 'image/jpeg', null, true);
    }
}
