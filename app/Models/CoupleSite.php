<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Models\Concerns\HasEncryptedRouteKey;
use Database\Factories\CoupleSiteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Override;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $plan_id
 * @property CoupleSiteType $type
 * @property string $title
 * @property array<int, string>|null $people_names
 * @property Carbon|null $main_date
 * @property string|null $message
 * @property array<string, mixed>|null $content
 * @property string $slug
 * @property CoupleSiteStatus $status
 * @property string|null $public_url
 * @property string|null $music_url
 * @property Carbon|null $published_at
 * @property Carbon|null $expires_at
 * @property-read User $user
 * @property-read Plan|null $plan
 * @property-read Collection<int, CoupleSitePhoto> $photos
 * @property-read CoupleSitePhoto|null $coverPhoto
 */
#[Fillable([
    'user_id',
    'plan_id',
    'type',
    'title',
    'people_names',
    'main_date',
    'message',
    'content',
    'slug',
    'status',
    'public_url',
    'music_url',
    'published_at',
    'expires_at',
])]
final class CoupleSite extends Model
{
    use HasEncryptedRouteKey;

    /** @use HasFactory<CoupleSiteFactory> */
    use HasFactory;

    /** @var array<int, string> */
    public const array PHOTO_POSITIONS = [
        'left top', 'center top', 'right top',
        'left center', 'center', 'right center',
        'left bottom', 'center bottom', 'right bottom',
    ];

    /**
     * Vaga esvaziada de propósito: fica em branco esperando o "+" em vez de puxar
     * outra foto do acervo para o lugar.
     */
    public const string EMPTY_SLOT = 'vazio';

    /**
     * Chave sem ponto: o Livewire trata ponto como caminho aninhado e remonta o array
     * na volta, derrubando as chaves planas. O formato antigo continua sendo lido.
     */
    public static function contentKey(string $key): string
    {
        return str_replace('.', '__', $key);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * @return HasMany<CoupleSitePhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(CoupleSitePhoto::class)->orderBy('sort_order');
    }

    /**
     * @return HasOne<CoupleSitePhoto, $this>
     */
    public function coverPhoto(): HasOne
    {
        return $this->hasOne(CoupleSitePhoto::class)->where('is_cover', true)->oldest('sort_order');
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return MorphMany<File, $this>
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function publicLink(): string
    {
        return $this->public_url ?: self::publicUrlFor($this->user_id, $this->slug);
    }

    /**
     * Um lugar só monta o endereço público: o id do dono abre o caminho, então o slug pode
     * se repetir entre usuários sem disputar endereço.
     */
    public static function publicUrlFor(int $userId, string $slug): string
    {
        return route('public-sites.show', [$userId, $slug]);
    }

    /**
     * Aceita "tipo.modelo" e também o formato antigo só com o modelo — nesse caso procura
     * em todos os tipos, senão um modelo de outro tipo cairia calado no padrão.
     */
    public function templateComponent(): string
    {
        $chosen = $this->text('template', 'classico');
        $fallback = 'public.templates.'.$this->type->value.'.classico';

        $candidates = str_contains($chosen, '.')
            ? [$chosen]
            : array_map(fn (string $type): string => $type.'.'.$chosen, array_keys((array) config('public_site.templates')));

        if (! str_contains($chosen, '.')) {
            array_unshift($candidates, $this->type->value.'.'.$chosen);
        }

        foreach ($candidates as $candidate) {
            if (view()->exists('components.public.templates.'.$candidate)) {
                return 'public.templates.'.$candidate;
            }
        }

        return $fallback;
    }

    /**
     * Texto padrão do tipo da página: amizade não fala como casal, aniversário não fala como retrospectiva.
     */
    public function typeCopy(string $key, string $fallback = ''): string
    {
        $value = SiteContent::value('types.'.$this->type->value.'.'.$key);

        return is_string($value) ? $value : $fallback;
    }

    /**
     * @return array<int, string>
     */
    public function typePhotos(): array
    {
        /** @var array<int, string> $photos */
        $photos = config('public_site.photos.'.$this->type->value, []);

        return $photos;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function timelineItems(): array
    {
        $stored = ($this->content ?? [])['timeline_items'] ?? null;

        /** @var array<int, array<string, string>> $items */
        $items = is_array($stored) && ! empty($stored) ? $stored : SiteContent::value('types.'.$this->type->value.'.timeline');

        foreach ($items as $index => $item) {
            $items[$index] = [
                'date' => $this->text('timeline.'.$index.'.date', (string) ($item['date'] ?? '')),
                'title' => $this->text('timeline.'.$index.'.title', (string) ($item['title'] ?? '')),
                'body' => $this->text('timeline.'.$index.'.body', (string) ($item['body'] ?? '')),
                'icon' => (string) ($item['icon'] ?? 'favorite'),
            ];
        }

        $limit = $this->plan?->photoLimit();

        return is_null($limit) ? $items : array_slice($items, 0, max($limit, 1));
    }

    /**
     * Cheio no teto do plano: o botão de adicionar capítulo nem aparece.
     */
    public function canAddTimelineItem(): bool
    {
        $limit = $this->plan?->photoLimit();

        return is_null($limit) || count($this->timelineItems()) < $limit;
    }

    /**
     * Cada seção escolhe as próprias fotos do acervo; sem escolha, cai na ordem de envio.
     * Vaga sem foto volta com url vazia — quem exibe decide se vira "+" ou some.
     *
     * @return array<int, array{id: int|null, url: string, caption: string, slot: int}>
     */
    public function sectionPhotos(string $section, int $limit): array
    {
        $photos = [];

        for ($index = 0; $index < $limit; $index++) {
            $photo = $this->sectionPhoto($section, $index);

            if ($photo instanceof CoupleSitePhoto) {
                $photos[] = ['id' => $photo->id, 'url' => $photo->url(), 'caption' => $photo->caption ?: $this->title, 'slot' => $index];

                continue;
            }

            if ($this->photos->isEmpty() && ! $this->slotCleared($section, $index)) {
                $fallbacks = $this->typePhotos();
                $photos[] = ['id' => null, 'url' => $fallbacks[$index % count($fallbacks)], 'caption' => $this->typeCopy('gallery_title'), 'slot' => $index];

                continue;
            }

            $photos[] = ['id' => null, 'url' => '', 'caption' => '', 'slot' => $index];
        }

        return $photos;
    }

    /**
     * Vagas da galeria já prontas para exibir: no editor as vazias viram o "+", e na
     * página publicada elas somem para não abrir buraco no mosaico.
     *
     * @return array<int, array{id: int|null, url: string, caption: string, slot: int}>
     */
    public function galleryTiles(int $limit, bool $editable): array
    {
        $tiles = $this->sectionPhotos('gallery', $this->gallerySlots($limit));

        if ($editable) {
            return $tiles;
        }

        return array_values(array_filter($tiles, fn (array $tile): bool => $tile['url'] !== ''));
    }

    public function slotCleared(string $section, int $index): bool
    {
        return $this->text('photos.'.$section.'.'.$index, '') === self::EMPTY_SLOT;
    }

    public function sectionPhotoUrl(string $section, int $index): string
    {
        $photo = $this->sectionPhoto($section, $index);

        if ($photo instanceof CoupleSitePhoto) {
            return $photo->url();
        }

        $fallbacks = $this->typePhotos();

        return $fallbacks[$index % count($fallbacks)];
    }

    /**
     * Onde a foto deve ficar ancorada no recorte — evita cortar o rosto nas divs menores.
     */
    public function sectionPhotoPosition(string $section, int $index): string
    {
        $value = $this->text('photos.'.$section.'.'.$index.'.pos', 'center');

        return in_array($value, self::PHOTO_POSITIONS, true) ? $value : 'center';
    }

    public function sectionPhotoId(string $section, int $index): ?int
    {
        return $this->sectionPhoto($section, $index)?->id;
    }

    /**
     * @return array<int, array{id: int|null, url: string, caption: string, slot: int}>
     */
    public function galleryPhotos(int $limit): array
    {
        return $this->sectionPhotos('gallery', $this->gallerySlots($limit));
    }

    /**
     * Quem manda no número de posições é o plano: quem paga por 15 fotos precisa ver as 15
     * vagas para preencher. O número que o template passa é só o padrão de quem ainda não
     * escolheu plano.
     */
    public function gallerySlots(int $limit): int
    {
        $doPlano = $this->plan?->photoLimit();

        return is_null($doPlano) ? $limit : max($doPlano, 1);
    }

    /**
     * @return array<int, string>
     */
    public function galleryUrls(int $limit): array
    {
        return array_column($this->galleryTiles($limit, editable: false), 'url');
    }

    public function sectionHidden(string $section): bool
    {
        return $this->text('hide.'.$section, '') === '1';
    }

    public function timelinePhotoUrl(int $index): string
    {
        return $this->sectionPhotoUrl('timeline', $index);
    }

    public function text(string $key, string $default): string
    {
        $content = $this->content ?? [];
        $value = $content[self::contentKey($key)] ?? $content[$key] ?? null;

        return is_string($value) && mb_trim($value) !== '' ? $value : $default;
    }

    public function backgroundColor(): string
    {
        $value = $this->text('background_color', '');

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? $value : '';
    }

    public function usesImageAsPageBackground(): bool
    {
        return (bool) (($this->content ?? [])['background_as_page'] ?? false);
    }

    public function peopleLabel(): string
    {
        $names = $this->people_names ?? [];

        if (empty($names)) {
            return (string) $this->title;
        }

        return implode(', ', $names);
    }

    public function peopleCount(): int
    {
        return count($this->people_names ?? []);
    }

    public function daysSinceMainDate(): int
    {
        if (is_null($this->main_date)) {
            return 0;
        }

        return abs((int) $this->main_date->diffInDays(now()));
    }

    public function monthsSinceMainDate(): int
    {
        return (int) floor($this->daysSinceMainDate() / 30);
    }

    public function yearsSinceMainDate(): int
    {
        return max((int) $this->main_date?->diffInYears(now()), 0);
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === CoupleSiteStatus::Active
            && (is_null($this->expires_at) || $this->expires_at->isFuture());
    }

    /**
     * A capa é a imagem de fundo enviada para isso — nunca a primeira foto da galeria,
     * senão mandar uma foto para a galeria repinta o topo da página.
     */
    public function coverImageUrl(): string
    {
        return $this->ownCoverUrl() ?? $this->typePhotos()[0] ?? config()->string('public_site.placeholder_photo');
    }

    /**
     * Só a capa que o cliente enviou: a ilustração de apoio é SVG, e cartão de link não mostra SVG.
     */
    public function ownCoverUrl(): ?string
    {
        $backgroundFile = $this->files
            ->filter(fn (File $file): bool => str_contains((string) $file->file_path, 'couple-sites/background'))
            ->sortByDesc('id')
            ->first();

        return $backgroundFile?->url() ?? $this->coverPhoto?->url();
    }

    /**
     * Página em memória com os textos e as ilustrações padrão do tipo, para mostrar um modelo.
     * Nunca é salva.
     */
    public static function example(CoupleSiteType $type, string $template): self
    {
        $site = new self([
            'type' => $type,
            'main_date' => now()->subYears($type === CoupleSiteType::Birthday ? 30 : 5),
            'content' => ['template' => $type->value.'.'.$template],
        ]);

        $site->fill(['title' => $site->typeCopy('section_title'), 'people_names' => [$site->typeCopy('people')]]);

        return $site
            ->setRelation('plan', null)
            ->setRelation('photos', new Collection)
            ->setRelation('coverPhoto', null)
            ->setRelation('files', new Collection);
    }

    /**
     * Cor de fundo escolhida pelo cliente pede letra clara ou escura, seja qual for o tema do
     * aparelho de quem visita. Vazio quando não há cor escolhida.
     */
    public function backgroundTheme(): string
    {
        $color = $this->backgroundColor();

        if ($color === '') {
            return '';
        }

        [$red, $green, $blue] = array_map(hexdec(...), mb_str_split(mb_substr($color, 1), 2));

        return ($red * 299 + $green * 587 + $blue * 114) / 1000 >= 128 ? 'light' : 'dark';
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'type' => CoupleSiteType::class,
            'status' => CoupleSiteStatus::class,
            'people_names' => 'array',
            'content' => 'array',
            'main_date' => 'date',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    private function sectionPhoto(string $section, int $index): ?CoupleSitePhoto
    {
        $chosen = $this->text('photos.'.$section.'.'.$index, '');

        if ($chosen === self::EMPTY_SLOT) {
            return null;
        }

        if (is_numeric($chosen)) {
            return $this->photos->firstWhere('id', (int) $chosen);
        }

        return $this->photos->get($index);
    }
}
