<?php

declare(strict_types=1);

namespace App\Livewire\CoupleSites;

use App\Enums\CoupleSiteType;
use App\Models\CoupleSite as CoupleSiteModel;
use App\Models\CoupleSitePhoto;
use App\Models\Plan;
use App\Models\User;
use App\Services\CoupleSites\CoupleSiteService;
use App\Services\CoupleSites\DTO\CreateCoupleSiteData;
use App\Services\CoupleSites\DTO\UpdateCoupleSiteData;
use App\Services\FileService;
use App\Services\Media\CoupleSitePhotoService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @property-read bool $isEditing
 * @property-read array<string, string> $placeholders
 * @property-read string $mode
 * @property-read CoupleSiteModel $previewSite
 * @property-read Collection<int, Plan> $plans
 * @property-read int|null $photoLimit
 * @property-read int|null $remainingPhotos
 */
#[Title('Página')]
final class CoupleSite extends Component
{
    use WithFileUploads;

    /** @var array<int, string> */
    private const array REMOVABLE_SECTIONS = ['gallery', 'timeline', 'counter'];

    /** @var array<int, string> */
    private const array PHOTO_SECTIONS = ['gallery', 'timeline'];

    /** @var array<int, string> */
    private const array CONFIRMABLE_ACTIONS = ['deletePhoto', 'removeTimelineItem', 'toggleSection'];

    /** @var array<int, string> */
    private const array INLINE_FIELDS = ['title', 'people_names', 'message'];

    /** @var array<int, string> */
    private const array EDITABLE_KEYS = [
        'counter.eyebrow',
        'gallery.eyebrow',
        'gallery.title',
        'timeline.eyebrow',
        'timeline.title',
        'template',
        'section.title',
        'music.title',
        'music.body',
        'hide.gallery',
        'hide.timeline',
        'hide.counter',
        'background_color',
        'background_as_page',
    ];

    public ?CoupleSiteModel $site = null;

    public bool $showPaymentModal = false;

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

    /** @var array<string, mixed> */
    public array $content = [];

    /** @var array{action: string, arg: string, title: string, message: string}|null */
    public ?array $confirming = null;

    public ?string $pickingSection = null;

    public ?int $pickingIndex = null;

    /**
     * Sem site, a tela de criar vira a de editar: nasce um rascunho e a URL passa a ter o id.
     */
    public function mount(CoupleSiteService $siteService, ?CoupleSiteModel $site = null): void
    {
        throw_if($site instanceof CoupleSiteModel && $site->user_id !== Auth::id(), NotFoundHttpException::class);

        $isNewDraft = ! $site instanceof CoupleSiteModel;
        $site ??= $this->startDraft($siteService);

        if ($site instanceof CoupleSiteModel && $isNewDraft) {
            $this->redirectRoute('pages.edit', $site, navigate: true);

            return;
        }

        if ($site instanceof CoupleSiteModel) {
            $this->content = $site->content ?? [];
            $this->normalizeTemplate($site);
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

    /**
     * Acompanha o que está sendo digitado: com o endereço em branco, o título é quem manda —
     * é dele que o slug sai no save.
     */
    #[Computed]
    public function publicUrlPreview(): string
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return '';
        }

        $desired = $this->slug !== '' ? $this->slug : $this->title;
        $desired = $desired !== '' ? $desired : $this->placeholders['slug'];

        return CoupleSiteModel::publicUrlFor(
            $user->id,
            resolve(CoupleSiteService::class)->uniqueSlug($user, $desired, $this->site)
        );
    }

    public function updated(string $property): void
    {
        if (! $this->site instanceof CoupleSiteModel || ! str_starts_with($property, 'content')) {
            return;
        }

        $this->site->update(['content' => $this->content]);
    }

    /**
     * @return Collection<int, Plan>
     */
    #[Computed]
    public function plans(): Collection
    {
        return Plan::query()->where('is_active', true)->orderBy('price_cents')->get();
    }

    /**
     * Null significa ilimitado.
     */
    #[Computed]
    public function photoLimit(): ?int
    {
        return $this->site?->plan?->photoLimit();
    }

    #[Computed]
    public function remainingPhotos(): ?int
    {
        if (is_null($this->photoLimit)) {
            return null;
        }

        return max($this->photoLimit - ($this->site?->photos->count() ?? 0), 0);
    }

    public function choosePlan(int $planId): void
    {
        if (! $this->site instanceof CoupleSiteModel || $this->plans->doesntContain('id', $planId)) {
            return;
        }

        $this->site->update(['plan_id' => $planId]);
        $this->site->refresh();

        unset($this->photoLimit, $this->remainingPhotos);
    }

    /**
     * Cada capítulo tem sua imagem, então o teto acompanha o do plano.
     */
    public function addTimelineItem(): void
    {
        $items = $this->timelineItems();

        $limit = $this->photoLimit;

        if (! is_null($limit) && count($items) >= $limit) {
            $this->addError('timeline', 'Seu plano permite '.$limit.' capítulos. Troque de plano para adicionar mais.');

            return;
        }

        $items[] = ['date' => 'Nova data', 'title' => 'Novo capítulo', 'body' => 'Conte o que aconteceu aqui.', 'icon' => 'favorite'];

        $this->storeTimeline($items);
    }

    public function removeTimelineItem(int $index): void
    {
        $items = $this->timelineItems();

        if (! array_key_exists($index, $items) || count($items) <= 1) {
            return;
        }

        unset($items[$index]);

        $this->reindexTimelinePhotos($index, count($items) + 1);

        $this->storeTimeline(array_values($items));
    }

    public function updatedBackgroundImage(FileService $fileService): void
    {
        $user = Auth::user();
        $site = $this->site;

        if (! $site instanceof CoupleSiteModel || ! $user instanceof User || is_null($this->background_image)) {
            return;
        }

        $this->validate([
            'background_image' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:'.config()->integer('uploads.max_kilobytes')],
        ], [], ['background_image' => 'imagem de fundo']);

        $this->processBackgroundImage($fileService, $user, $site);

        $site->refresh();

        unset($this->previewSite);
    }

    public function toggleSection(string $section): void
    {
        if (! in_array($section, self::REMOVABLE_SECTIONS, true)) {
            return;
        }

        $current = $this->content[CoupleSiteModel::contentKey('hide.'.$section)] ?? '';

        $this->setText('hide.'.$section, $current === '1' ? '' : '1');
    }

    public function askConfirm(string $action, string $arg, string $title, string $message): void
    {
        if (! in_array($action, self::CONFIRMABLE_ACTIONS, true)) {
            return;
        }

        $this->confirming = ['action' => $action, 'arg' => $arg, 'title' => $title, 'message' => $message];
    }

    public function confirmAction(): void
    {
        $pedido = $this->confirming;
        $this->confirming = null;

        if (is_null($pedido) || ! in_array($pedido['action'], self::CONFIRMABLE_ACTIONS, true)) {
            return;
        }

        match ($pedido['action']) {
            'deletePhoto' => $this->deletePhoto((int) $pedido['arg']),
            'removeTimelineItem' => $this->removeTimelineItem((int) $pedido['arg']),
            default => $this->toggleSection($pedido['arg']),
        };
    }

    public function pickPhoto(string $section, int $index): void
    {
        if (! in_array($section, self::PHOTO_SECTIONS, true)) {
            return;
        }

        $this->pickingSection = $section;
        $this->pickingIndex = $index;
    }

    /**
     * Esvazia a vaga sem apagar a foto do acervo: o lugar fica com o "+" em vez de
     * puxar a próxima imagem enviada para o buraco.
     */
    public function clearSlot(string $section, int $index): void
    {
        if (! in_array($section, self::PHOTO_SECTIONS, true)) {
            return;
        }

        $this->setText('photos.'.$section.'.'.$index, CoupleSiteModel::EMPTY_SLOT);
    }

    public function assignPhoto(int $photoId): void
    {
        $site = $this->site;

        if (is_null($this->pickingSection) || is_null($this->pickingIndex) || ! $site instanceof CoupleSiteModel) {
            return;
        }

        if ($site->photos->doesntContain('id', $photoId)) {
            return;
        }

        $this->setText('photos.'.$this->pickingSection.'.'.$this->pickingIndex, (string) $photoId);

        $this->pickingSection = null;
        $this->pickingIndex = null;
    }

    /**
     * Edição inline de campo do próprio site: grava na hora, como já acontece com os
     * rótulos. Antes só mexia no estado, então recarregar a página perdia o texto.
     */
    public function saveField(string $field, string $value): void
    {
        if (! in_array($field, self::INLINE_FIELDS, true)) {
            return;
        }

        $value = mb_substr(mb_trim(strip_tags($value)), 0, 5000);

        $this->{$field} = $value;

        $site = $this->site;

        if (! $site instanceof CoupleSiteModel) {
            return;
        }

        $site->update(match ($field) {
            'people_names' => ['people_names' => $this->splitNames($value)],
            'title' => ['title' => $value],
            default => ['message' => $value],
        });

        $this->site = $site;

        unset($this->previewSite);
    }

    public function setText(string $key, string $value): void
    {
        $patterns = '/^(timeline\.\d+\.(date|title|body)|photos\.(gallery|timeline)\.\d+(\.pos)?)$/';

        if (! in_array($key, self::EDITABLE_KEYS, true) && preg_match($patterns, $key) !== 1) {
            return;
        }

        $value = mb_substr(mb_trim(strip_tags($value)), 0, 500);

        if (str_ends_with($key, '.pos') && ! in_array($value, CoupleSiteModel::PHOTO_POSITIONS, true)) {
            return;
        }

        $normalizada = CoupleSiteModel::contentKey($key);

        if ($normalizada !== $key) {
            unset($this->content[$key]);
        }

        $this->content[$normalizada] = $value;

        unset($this->previewSite);

        $this->site?->update(['content' => $this->content]);
    }

    /**
     * Monta um site em memória com o que está no formulário — nunca é salvo, serve só
     * para renderizar o template como ele ficaria.
     */
    #[Computed]
    public function previewSite(): CoupleSiteModel
    {
        $original = $this->site;
        $site = $original instanceof CoupleSiteModel ? $original->replicate() : new CoupleSiteModel();

        if ($original instanceof CoupleSiteModel) {
            $original->loadMissing(['photos', 'coverPhoto', 'files']);
            $site->setRelation('photos', $original->photos);
            $site->setRelation('coverPhoto', $original->coverPhoto);
            $site->setRelation('files', $original->files);
        }

        $site->fill([
            'type' => $this->type,
            'title' => $this->title !== '' ? $this->title : $this->placeholders['title'],
            'people_names' => $this->splitNames($this->people_names),
            'main_date' => $this->main_date,
            'message' => $this->message,
            'music_url' => $this->music_url,
            'content' => $this->content,
        ]);

        return $site;
    }

    /**
     * Grava o que já existe sem exigir a página completa — o status continua rascunho.
     */
    public function saveDraft(CoupleSiteService $siteService): void
    {
        $site = $this->site;

        if (! $site instanceof CoupleSiteModel) {
            return;
        }

        $siteService->update($site, new UpdateCoupleSiteData(
            type: CoupleSiteType::from($this->type),
            title: $this->title,
            peopleNames: $this->splitNames($this->people_names),
            mainDate: filled($this->main_date) ? Date::parse($this->main_date) : null,
            message: $this->message !== '' ? $this->message : null,
            musicUrl: $this->music_url,
            slug: $this->slug !== '' ? $this->slug : null,
            content: $this->content,
        ));

        $this->site = $site->refresh();

        unset($this->previewSite);

        session()->flash('status', 'Rascunho salvo.');
    }

    /**
     * Faltando campo para publicar o trabalho não se perde: o rascunho é gravado antes de a
     * validação estourar.
     */
    public function save(CoupleSiteService $siteService, CoupleSitePhotoService $photoService, FileService $fileService): void
    {
        try {
            $this->validate($this->rules());
        } catch (ValidationException $validationException) {
            $this->saveDraft($siteService);

            throw $validationException;
        }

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
                    content: $this->content,
                ));

                $this->processBackgroundImage($fileService, $user, $site);
                $this->processGalleryPhotos($photoService, $site);

                return $site;
            });

            $this->site = $site;
            $this->offerPayment('Página criada com sucesso.');
        } catch (Exception $exception) {
            Log::channel('daily')->error('[ERRO] falha ao criar a página do casal', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'user_id' => $user->id,
            ]);
            $this->addError('save', 'Não foi possível criar a página. Tente de novo em alguns instantes.');
        }
    }

    /**
     * Sem plano escolhido não há checkout: a prévia é onde os planos ficam listados.
     */
    public function goToPayment(): void
    {
        if (! $this->site instanceof CoupleSiteModel) {
            return;
        }

        $plan = $this->site->plan;

        if (! $plan instanceof Plan) {
            $this->redirectRoute('pages.preview', $this->site, navigate: true);

            return;
        }

        $this->redirectRoute('checkout', [$this->site, $plan], navigate: true);
    }

    public function keepEditing(): void
    {
        $this->showPaymentModal = false;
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
                    content: $this->content,
                ));

                $this->processBackgroundImage($fileService, $user, $site);
                $this->processGalleryPhotos($photoService, $site);
            });

            $this->offerPayment('Página atualizada com sucesso.');
        } catch (Exception $exception) {
            Log::channel('daily')->error('[ERRO] falha ao atualizar a página do casal', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'site_id' => $this->site?->id,
                'user_id' => Auth::id(),
            ]);
            $this->addError('save', 'Não foi possível salvar a página. Tente de novo em alguns instantes.');
        }
    }

    /**
     * Roda depois que o Livewire terminou de receber TODOS os arquivos — com wire:change
     * a ação disparava no meio do upload e só via o primeiro.
     */
    public function updatedPhotos(): void
    {
        $this->uploadPhotosAutomatically(resolve(CoupleSitePhotoService::class));
    }

    public function uploadPhotosAutomatically(CoupleSitePhotoService $photoService): void
    {
        if (! $this->site instanceof CoupleSiteModel || empty($this->photos)) {
            return;
        }

        $this->validate([
            'photos' => ['array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:'.config()->integer('uploads.max_kilobytes')],
        ], [], ['photos.*' => 'foto']);

        if (! is_null($this->remainingPhotos) && count($this->photos) > $this->remainingPhotos) {
            $this->photos = [];
            $this->addError('photos', 'Seu plano permite '.$this->photoLimit.' fotos. Troque de plano para enviar mais.');

            return;
        }

        try {
            $successCount = 0;

            foreach ($this->photos as $index => $photo) {
                if (! ($photo instanceof UploadedFile)) {
                    continue;
                }

                $photoService->store($this->site, $photo, $this->site->photos()->count() + $index);

                $successCount++;
            }

            if ($successCount > 0) {
                $this->site->refresh()->load('photos');

                unset($this->previewSite, $this->remainingPhotos);
                $this->photos = [];
                $plural = $successCount > 1 ? 's' : '';
                session()->flash('status', sprintf('Foto%s adicionada%s com sucesso.', $plural, $plural));
            }
        } catch (Exception $exception) {
            Log::channel('daily')->error('[ERRO] falha no upload automático de fotos', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'site_id' => $this->site->id,
                'user_id' => Auth::id(),
            ]);
            $this->addError('photos', 'Não foi possível enviar as fotos. Tente de novo em alguns instantes.');
        }
    }

    public function movePhoto(int $photoId, int $direcao): void
    {
        $site = $this->site;

        if (! $site instanceof CoupleSiteModel) {
            return;
        }

        $photos = $site->photos()->orderBy('sort_order')->orderBy('id')->get();
        $current = $photos->search(fn (CoupleSitePhoto $photo): bool => $photo->id === $photoId);

        if ($current === false) {
            return;
        }

        $photo = $photos->get($current);
        $vizinho = $photos->get($current + ($direcao < 0 ? -1 : 1));

        if (! $photo instanceof CoupleSitePhoto || ! $vizinho instanceof CoupleSitePhoto) {
            return;
        }

        [$ordemFoto, $ordemVizinho] = [$photo->sort_order, $vizinho->sort_order];

        $photo->update(['sort_order' => $ordemVizinho]);
        $vizinho->update(['sort_order' => $ordemFoto]);

        $site->load('photos');

        unset($this->previewSite);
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
            $this->site->refresh()->load('photos');

            unset($this->previewSite, $this->remainingPhotos);

            session()->flash('status', 'Foto removida com sucesso.');
        } catch (Exception $exception) {
            Log::channel('daily')->error('[ERRO] falha ao remover a foto da página', [
                'exception' => $exception,
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'photo_id' => $photoId,
                'site_id' => $this->site->id,
                'user_id' => Auth::id(),
            ]);
            $this->addError('delete', 'Não foi possível remover a foto. Tente de novo em alguns instantes.');
        }
    }

    /**
     * Página salva e ainda sem pagamento: pergunta antes de tirar o usuário do editor.
     * Já publicada, não há o que cobrar e o fluxo segue direto para a prévia.
     */
    private function offerPayment(string $message): void
    {
        if ($this->site?->isPubliclyVisible() === true) {
            session()->flash('status', $message);
            $this->redirectRoute('pages.preview', $this->site, navigate: true);

            return;
        }

        $this->showPaymentModal = true;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function timelineItems(): array
    {
        return $this->previewSite->timelineItems();
    }

    /**
     * A foto do capítulo removido sai junto e as seguintes sobem uma posição.
     */
    private function reindexTimelinePhotos(int $removed, int $total): void
    {
        unset($this->content[CoupleSiteModel::contentKey('photos.timeline.'.$removed)]);

        for ($index = $removed + 1; $index < $total; $index++) {
            $key = CoupleSiteModel::contentKey('photos.timeline.'.$index);

            if (array_key_exists($key, $this->content)) {
                $this->content[CoupleSiteModel::contentKey('photos.timeline.'.($index - 1))] = $this->content[$key];
                unset($this->content[$key]);
            }
        }
    }

    /**
     * @param  array<int, array<string, string>>  $items
     */
    private function storeTimeline(array $items): void
    {
        $this->content['timeline_items'] = $items;

        foreach (array_keys($this->content) as $key) {
            if (preg_match('/^timeline(\.|__)\d+(\.|__)(date|title|body)$/', (string) $key) === 1) {
                unset($this->content[$key]);
            }
        }

        unset($this->previewSite);

        $this->site?->update(['content' => $this->content]);
    }

    /**
     * Grava de volta o modelo já resolvido: valor antigo ou inválido é corrigido de uma vez,
     * em vez de cair calado no padrão a cada render.
     */
    private function normalizeTemplate(CoupleSiteModel $site): void
    {
        $resolvido = str_replace('public.templates.', '', $site->templateComponent());

        if (($this->content['template'] ?? null) === $resolvido) {
            return;
        }

        $this->content['template'] = $resolvido;

        $site->update(['content' => $this->content]);
    }

    /**
     * A tela de criação já nasce com um rascunho salvo, para o trabalho não se perder ao fechar.
     */
    private function startDraft(CoupleSiteService $siteService): ?CoupleSiteModel
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return null;
        }

        return $siteService->create($user, new CreateCoupleSiteData(
            type: CoupleSiteType::from($this->type),
            title: '',
        ));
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

            $photoService->store($site, $photo, $site->photos()->count() + $index);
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
            'main_date' => $this->isEditing || $this->previewSite->sectionHidden('counter')
                ? ['nullable', 'date']
                : ['required', 'date'],
            'message' => $this->isEditing ? ['nullable', 'string', 'max:5000'] : ['required', 'string', 'max:5000'],
            'music_url' => $this->isEditing ? ['nullable', 'url', 'max:255'] : ['required', 'url', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:120'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:'.config()->integer('uploads.max_kilobytes')],
            'photos' => ['array', 'max:'.($this->remainingPhotos ?? 100)],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:'.config()->integer('uploads.max_kilobytes')],
        ];
    }

    /**
     * Modelos agrupados por tipo, com o label do enum já resolvido: o blade não conhece enum.
     *
     * @return array<int, array{type: string, label: string, templates: array<string, string>}>
     */
    private function templateGroups(): array
    {
        $groups = [];

        /** @var array<string, array<string, string>> $configured */
        $configured = (array) config('public_site.templates');

        foreach ($configured as $type => $templates) {
            $groups[] = [
                'type' => $type,
                'label' => CoupleSiteType::from($type)->label(),
                'templates' => $templates,
            ];
        }

        return $groups;
    }

    /**
     * @return array<int, string>
     */
    private function splitNames(string $names): array
    {
        return array_values(array_filter(array_map(mb_trim(...), preg_split('/[,;&]+/', $names) ?: [])));
    }

    public function render(): View
    {
        return view('livewire.couple-sites.couple-site', [
            'types' => CoupleSiteType::cases(),
            'photoPositions' => CoupleSiteModel::PHOTO_POSITIONS,
            'templateGroups' => $this->templateGroups(),
            'maxMegabytes' => config('uploads.max_megabytes'),
        ]);
    }
}
