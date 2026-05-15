<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\DTOs\CoupleSites\UpdateCoupleSiteData;
use App\Enums\CoupleSiteType;
use App\Models\CoupleSite;
use App\Models\Theme;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\Media\CoupleSitePhotoService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Title('Editar página')]
final class EditCoupleSite extends Component
{
    use WithFileUploads;

    public CoupleSite $site;

    public string $type = 'couple';

    public string $title = '';

    public string $people_names = '';

    public ?string $main_date = null;

    public string $message = '';

    public ?int $theme_id = null;

    public ?string $music_url = null;

    public string $slug = '';

    /** @var array<int, mixed> */
    public array $photos = [];

    public function mount(CoupleSite $site): void
    {
        throw_if($site->user_id !== Auth::id(), NotFoundHttpException::class);

        $site->load(['photos', 'theme']);
        $this->site = $site;

        $this->type = $site->type->value;
        $this->title = $site->title;
        $this->people_names = implode(', ', $site->people_names ?? []);
        $this->main_date = $site->main_date?->format('Y-m-d');
        $this->message = (string) $site->message;
        $this->theme_id = $site->theme_id;
        $this->music_url = $site->music_url;
        $this->slug = $site->slug;
    }

    public function save(CoupleSiteService $siteService, CoupleSitePhotoService $photoService): void
    {
        /** @var array{type: string, title: string, people_names?: string|null, main_date?: string|null, message?: string|null, theme_id?: int|string|null, music_url?: string|null, slug?: string|null} $validated */
        $validated = $this->validate($this->rules());

        $site = $siteService->update($this->site, new UpdateCoupleSiteData(
            type: CoupleSiteType::from((string) $validated['type']),
            title: (string) $validated['title'],
            peopleNames: $this->splitNames($validated['people_names'] ?? ''),
            mainDate: filled($validated['main_date'] ?? null) ? Date::parse((string) $validated['main_date']) : null,
            message: filled($validated['message'] ?? null) ? (string) $validated['message'] : null,
            themeId: filled($validated['theme_id'] ?? null) ? (int) $validated['theme_id'] : null,
            musicUrl: filled($validated['music_url'] ?? null) ? (string) $validated['music_url'] : null,
            slug: filled($validated['slug'] ?? null) ? (string) $validated['slug'] : null,
        ));

        foreach ($this->photos as $index => $photo) {
            if ($photo instanceof UploadedFile) {
                $photoService->store($site, $photo, $site->photos()->count() + $index, $site->photos()->doesntExist() && $index === 0);
            }
        }

        session()->flash('status', 'Página atualizada com sucesso.');
        $this->redirectRoute('pages.preview', $site, navigate: true);
    }

    public function render(): View
    {
        return view('livewire.couple-sites.edit-couple-site', [
            'themes' => Theme::query()->where('is_active', true)->orderBy('name')->get(),
            'types' => CoupleSiteType::cases(),
            'mode' => 'edit',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'type' => ['required', 'in:couple,friendship,retrospective,birthday,other'],
            'title' => ['required', 'string', 'max:120'],
            'people_names' => ['nullable', 'string', 'max:255'],
            'main_date' => ['nullable', 'date'],
            'message' => ['nullable', 'string', 'max:5000'],
            'theme_id' => ['nullable', 'exists:themes,id'],
            'music_url' => ['nullable', 'url', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:120'],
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
