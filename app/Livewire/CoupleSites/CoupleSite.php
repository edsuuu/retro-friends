<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\DTOs\CoupleSites\CreateCoupleSiteData;
use App\DTOs\CoupleSites\UpdateCoupleSiteData;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite as CoupleSiteModel;
use App\Models\CoupleSitePhoto;
use App\Models\User;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\FileService;
use App\Services\Media\CoupleSitePhotoService;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property-read bool $isEditing
 */
#[Title('Página')]
final class CoupleSite extends Component
{
    use WithFileUploads;

    public ?CoupleSiteModel $site = null;

    public string $type = 'couple';

    public string $title = '';

    public string $people_names = '';

    public ?string $main_date = null;

    public string $message = '';

    public ?string $music_url = null;

    public string $slug = '';

    /** @var array<int, mixed> */
    public array $photos = [];

    public mixed $background_image = null;

    public function mount(?CoupleSiteModel $site = null): void
    {
        if ($site instanceof CoupleSiteModel) {
            throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);
            $site->load(['photos']);
            $this->site = $site;

            $this->type = $site->type->value;
            $this->title = $site->title;
            $this->people_names = implode(', ', $site->people_names ?? []);
            $this->main_date = $site->main_date?->format('Y-m-d');
            $this->message = (string) $site->message;
            $this->music_url = $site->music_url;
            $this->slug = $site->slug;
        }
    }

    /** @return array<string, string> */
    #[Computed]
    public function placeholders(): array
    {
        return match ($this->type) {
            'couple' => [
                'title' => 'Ex.: Ana & Gabriel, Retrospectiva 2026',
                'people_names' => 'Ana, Gabriel',
                'message' => 'Escreva uma mensagem especial para o casal...',
                'slug' => 'ana-gabriel-historia',
            ],
            'friendship' => [
                'title' => 'Ex.: Amizade de 10 Anos',
                'people_names' => 'João, Maria, Pedro',
                'message' => 'Compartilhe momentos especiais com seus amigos...',
                'slug' => 'nossa-amizade',
            ],
            'retrospective' => [
                'title' => 'Ex.: 2026 em Retrospectiva',
                'people_names' => 'Seu nome',
                'message' => 'Resuma os momentos marcantes de 2026...',
                'slug' => 'retrospectiva-2026',
            ],
            'birthday' => [
                'title' => 'Ex.: Parabéns ao João!',
                'people_names' => 'João',
                'message' => 'Deixe uma mensagem especial de aniversário...',
                'slug' => 'parabens-joao',
            ],
            default => [
                'title' => 'Ex.: Ana & Gabriel, Retrospectiva 2026',
                'people_names' => 'Ana, Gabriel',
                'message' => 'Escreva a mensagem que vai aparecer na página...',
                'slug' => 'nossa-historia',
            ]
        };
    }

    #[Computed]
    public function isEditing(): bool
    {
        return $this->site instanceof CoupleSiteModel;
    }

    #[Computed]
    public function mode(): string
    {
        return $this->isEditing ? 'edit' : 'create';
    }

    public function save(CoupleSiteService $siteService, CoupleSitePhotoService $photoService, FileService $fileService): void
    {
        if ($this->isEditing) {
            $this->update($siteService, $photoService, $fileService);

            return;
        }

        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        /** @var array{type: string, title: string, people_names?: string|null, main_date?: string|null, message?: string|null, music_url?: string|null, slug?: string|null} $validated */
        $validated = $this->validate($this->rules());

        try {
            $site = DB::transaction(function () use ($siteService, $photoService, $fileService, $user, $validated): CoupleSiteModel {
                $site = $siteService->create($user, new CreateCoupleSiteData(
                    type: CoupleSiteType::from((string) $validated['type']),
                    title: (string) $validated['title'],
                    peopleNames: $this->splitNames($validated['people_names'] ?? ''),
                    mainDate: filled($validated['main_date'] ?? null) ? Date::parse((string) $validated['main_date']) : null,
                    message: filled($validated['message'] ?? null) ? (string) $validated['message'] : null,
                    musicUrl: filled($validated['music_url'] ?? null) ? (string) $validated['music_url'] : null,
                    slug: filled($validated['slug'] ?? null) ? (string) $validated['slug'] : null,
                ));

                $this->processBackgroundImage($fileService, $user, $site);
                $this->processGalleryPhotos($photoService, $site);

                return $site;
            });

            $this->redirectRoute('pages.preview', $site, navigate: true);
        } catch (Exception $exception) {
            Log::error('Erro ao criar página', [
                'exception' => $exception,
                'user_id' => $user->id ?? null,
                'trace' => $exception->getTraceAsString(),
            ]);
            $this->addError('save', 'Erro ao criar página: '.$exception->getMessage());
        }
    }

    public function update(CoupleSiteService $siteService, CoupleSitePhotoService $photoService, FileService $fileService): void
    {
        assert($this->site instanceof CoupleSiteModel);

        $user = Auth::user();
        abort_unless($user instanceof User, 403);

        /** @var array{type: string, title: string, people_names?: string|null, main_date?: string|null, message?: string|null, music_url?: string|null, slug?: string|null} $validated */
        $validated = $this->validate($this->rules());

        $currentSite = $this->site;

        try {
            DB::transaction(function () use ($siteService, $photoService, $fileService, $validated, $user, $currentSite): void {
                $site = $siteService->update($currentSite, new UpdateCoupleSiteData(
                    type: CoupleSiteType::from((string) $validated['type']),
                    title: (string) $validated['title'],
                    peopleNames: $this->splitNames($validated['people_names'] ?? ''),
                    mainDate: filled($validated['main_date'] ?? null) ? Date::parse((string) $validated['main_date']) : null,
                    message: filled($validated['message'] ?? null) ? (string) $validated['message'] : null,
                    musicUrl: filled($validated['music_url'] ?? null) ? (string) $validated['music_url'] : null,
                    slug: filled($validated['slug'] ?? null) ? (string) $validated['slug'] : null,
                ));

                $this->processBackgroundImage($fileService, $user, $site);
                $this->processGalleryPhotos($photoService, $site);
            });

            session()->flash('status', 'Página atualizada com sucesso.');
            $this->redirectRoute('pages.preview', $this->site, navigate: true);
        } catch (Exception $exception) {
            Log::error('Erro ao atualizar página', [
                'exception' => $exception,
                'site_id' => $this->site->id,
                'user_id' => Auth::id(),
                'trace' => $exception->getTraceAsString(),
            ]);
            $this->addError('save', 'Erro ao salvar página: '.$exception->getMessage());
        }
    }

    public function uploadPhotosAutomatically(CoupleSitePhotoService $photoService): void
    {
        if (! $this->isEditing || $this->photos === []) {
            return;
        }

        assert($this->site instanceof CoupleSiteModel);

        try {
            $successCount = 0;

            foreach ($this->photos as $index => $photo) {
                if (! ($photo instanceof UploadedFile)) {
                    continue;
                }

                $photoService->store(
                    $this->site,
                    $photo,
                    $this->site->photos()->count() + $index,
                    $this->site->photos()->doesntExist() && $index === 0
                );

                $successCount++;
            }

            if ($successCount > 0) {
                $this->site->refresh();
                $this->photos = [];
                $plural = $successCount > 1 ? 's' : '';
                session()->flash('status', sprintf('Foto%s adicionada%s com sucesso.', $plural, $plural));
            }
        } catch (Exception $exception) {
            Log::error('Erro ao fazer upload automático de fotos', [
                'exception' => $exception,
                'site_id' => $this->site->id,
                'user_id' => Auth::id(),
                'trace' => $exception->getTraceAsString(),
            ]);
            $this->addError('photos', 'Erro ao fazer upload: '.$exception->getMessage());
        }
    }

    public function deletePhoto(int|string $photoId): void
    {
        abort_unless($this->isEditing, 403);

        assert($this->site instanceof CoupleSiteModel);

        abort_if($this->site->user_id !== Auth::id(), 403);

        try {
            /** @var CoupleSitePhoto $photo */
            $photo = $this->site->photos()->findOrFail($photoId);
            $photo->delete();
            $this->site->refresh();
            session()->flash('status', 'Foto removida com sucesso.');
        } catch (Exception $exception) {
            Log::error('Erro ao remover foto', [
                'exception' => $exception,
                'photo_id' => $photoId,
                'site_id' => $this->site->id,
                'user_id' => Auth::id(),
                'trace' => $exception->getTraceAsString(),
            ]);
            $this->addError('delete', 'Erro ao remover foto: '.$exception->getMessage());
        }
    }

    public function render(): View
    {
        return view('livewire.couple-sites.couple-site', [
            'types' => CoupleSiteType::cases(),
        ]);
    }

    private function processBackgroundImage(FileService $fileService, User $user, CoupleSiteModel $site): void
    {
        if (! ($this->background_image instanceof UploadedFile)) {
            return;
        }

        $fileService->upload($this->background_image, $user->id, $site, 'couple-sites/background');
    }

    private function processGalleryPhotos(CoupleSitePhotoService $photoService, CoupleSiteModel $site): void
    {
        foreach ($this->photos as $index => $photo) {
            if (! ($photo instanceof UploadedFile)) {
                continue;
            }

            $photoService->store($site, $photo, $site->photos()->count() + $index, $site->photos()->doesntExist() && $index === 0);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'type' => ['required', 'in:couple,friendship,retrospective,birthday'],
            'title' => ['required', 'string', 'max:120'],
            'people_names' => $this->isEditing ? ['nullable', 'string', 'max:255'] : ['required', 'string', 'max:255'],
            'main_date' => $this->isEditing ? ['nullable', 'date'] : ['required', 'date'],
            'message' => $this->isEditing ? ['nullable', 'string', 'max:5000'] : ['required', 'string', 'max:5000'],
            'music_url' => $this->isEditing ? ['nullable', 'url', 'max:255'] : ['required', 'url', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:120'],
            'background_image' => ['nullable', 'image', 'max:5120'],
            'photos' => ['array', 'max:20'],
            'photos.*' => ['image', 'max:5120'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function splitNames(string $names): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/[,;&]+/', $names) ?: [])));
    }
}
