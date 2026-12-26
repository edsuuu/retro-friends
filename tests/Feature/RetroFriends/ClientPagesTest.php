<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Livewire\Client\Dashboard;
use App\Livewire\CoupleSites\CoupleSite;
use App\Livewire\CoupleSites\StartCoupleSite;
use App\Models\CoupleSite as CoupleSiteModel;
use App\Models\CoupleSitePhoto;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('user cannot edit another users page', function (): void {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($owner)->create();

    $this->actingAs($other)
        ->get(route('pages.edit', $site))
        ->assertNotFound();
});

test('abrir o editor da página de outro não altera a página', function (): void {
    $site = CoupleSiteModel::factory()->create([
        'type' => CoupleSiteType::Birthday,
        'content' => ['template' => 'confete'],
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('pages.edit', $site))
        ->assertNotFound();

    expect($site->fresh()->content)->toBe(['template' => 'confete']);
});

test('erro ao salvar, enviar ou remover não mostra o detalhe da exceção', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['content' => ['template' => 'couple.classico']]);
    $photo = CoupleSitePhoto::factory()->for($site)->create(['disk' => 'local']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    $fail = fn () => throw new RuntimeException('detalhe interno');
    CoupleSiteModel::updating($fail);
    CoupleSitePhoto::creating($fail);
    CoupleSitePhoto::deleting($fail);

    $component->set('title', 'Outro título')
        ->call('update')
        ->assertHasErrors('save')
        ->set('photos', [UploadedFile::fake()->image('foto.jpg')])
        ->assertHasErrors('photos')
        ->call('deletePhoto', $photo->id)
        ->assertHasErrors('delete');

    expect($component->errors()->all())->each->not->toContain('detalhe interno');
});

test('create page livewire validates required fields', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['title' => '']);

    Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site])
        ->call('save')
        ->assertHasErrors(['title' => 'required']);
});

test('create page trims message before saving', function (): void {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => CoupleSiteModel::factory()->for($user)->create()])
        ->set('type', CoupleSiteType::Couple->value)
        ->set('title', 'Nossa história')
        ->set('people_names', 'Ana, Gabriel')
        ->set('main_date', '2026-05-17')
        ->set('message', '   Mensagem com espaços   ')
        ->set('music_url', 'https://example.com/music')
        ->set('slug', 'nossa-historia')
        ->call('save');

    $this->assertDatabaseHas('couple_sites', [
        'user_id' => $user->id,
        'message' => 'Mensagem com espaços',
    ]);
});

test('share page hides public link until payment is approved', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create([
        'status' => CoupleSiteStatus::PendingPayment,
        'slug' => 'memoria-pendente',
    ]);

    $this->actingAs($user)
        ->get(route('pages.share', $site))
        ->assertOk()
        ->assertSee('Finalize o pagamento para compartilhar')
        ->assertDontSee('/p/memoria-pendente');
});

test('edição inline grava só chave conhecida', function (): void {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => CoupleSiteModel::factory()->for($user)->create()])
        ->call('setText', 'gallery.title', 'Nossos rolês')
        ->call('setText', 'timeline.0.body', 'Descrição nova')
        ->call('setText', 'invasor', 'nao entra');

    $content = $component->get('content');

    expect($content['gallery__title'])->toBe('Nossos rolês')
        ->and($content['timeline__0__body'])->toBe('Descrição nova')
        ->and($content)->not->toHaveKey('invasor');
});

test('cor de fundo fora do formato hex não é renderizada', function (): void {
    $site = new CoupleSiteModel(['content' => ['background_color' => 'red; background-image: url(javascript:alert(1))']]);

    expect($site->backgroundColor())->toBe('');
});

test('tela de criar só cria o rascunho no envio e manda para a primeira etapa', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('pages.create'))->assertOk()->assertSee('Criar rascunho');

    expect(CoupleSiteModel::query()->count())->toBe(0);

    $component = Livewire::actingAs($user)->test(StartCoupleSite::class)
        ->set('type', CoupleSiteType::Friendship->value)
        ->call('save')
        ->assertHasErrors(['title' => 'required']);

    expect(CoupleSiteModel::query()->count())->toBe(0);

    $component->set('title', 'Dez anos de amizade')->call('save')->assertHasNoErrors();

    $draft = CoupleSiteModel::query()->sole();

    expect($draft->user_id)->toBe($user->id)
        ->and($draft->status)->toBe(CoupleSiteStatus::Draft)
        ->and($draft->type)->toBe(CoupleSiteType::Friendship)
        ->and($draft->title)->toBe('Dez anos de amizade')
        ->and((string) $component->effects['redirect'])->toStartWith(url('/paginas/editar').'/')->toEndWith('/modelo');

    $this->get((string) $component->effects['redirect'])->assertOk()->assertSee('Dez anos de amizade');
});

test('cada etapa abre para o dono e não existe para outra pessoa', function (string $step, string $label): void {
    $site = CoupleSiteModel::factory()->create();

    $this->actingAs($site->user)
        ->get(route('pages.edit', [$site, $step]))
        ->assertOk()
        ->assertSeeHtml('<h1 class="mt-6 font-title text-title">'.$label.'</h1>');

    $this->actingAs(User::factory()->create())
        ->get(route('pages.edit', [$site, $step]))
        ->assertNotFound();
})->with([
    ['modelo', 'Modelo'],
    ['capa', 'Capa'],
    ['fotos', 'Fotos'],
    ['momentos', 'Momentos'],
    ['publicar', 'Publicar'],
]);

test('editar sem etapa abre o modelo e etapa desconhecida não existe', function (): void {
    $site = CoupleSiteModel::factory()->create();

    $this->actingAs($site->user)
        ->get(route('pages.edit', $site))
        ->assertOk()
        ->assertSee('Tipo da página');

    $this->get(route('pages.edit', $site).'/inventada')->assertNotFound();
});

test('trocar de etapa grava o que está na tela, e apagar um campo apaga no banco', function (): void {
    $site = CoupleSiteModel::factory()->create([
        'message' => 'Texto antigo',
        'main_date' => '2020-01-10',
        'music_url' => 'https://example.com/musica',
    ]);

    $component = Livewire::actingAs($site->user)
        ->test(CoupleSite::class, ['site' => $site, 'step' => 'capa'])
        ->set('title', 'Título novo')
        ->set('message', '')
        ->set('main_date', '')
        ->set('music_url', '')
        ->call('goToStep', 'fotos')
        ->assertHasNoErrors();

    expect((string) $component->effects['redirect'])->toEndWith('/fotos')
        ->and($site->fresh())
        ->title->toBe('Título novo')
        ->message->toBeNull()
        ->main_date->toBeNull()
        ->music_url->toBeNull();
});

test('apagar a música e salvar tira o link da página no ar', function (): void {
    $site = CoupleSiteModel::factory()->create([
        'status' => CoupleSiteStatus::Active,
        'published_at' => now(),
        'expires_at' => null,
        'music_url' => 'https://example.com/musica',
    ]);

    Livewire::actingAs($site->user)
        ->test(CoupleSite::class, ['site' => $site, 'step' => 'publicar'])
        ->set('music_url', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($site->fresh()->music_url)->toBeNull();
});

test('página no ar não troca de plano pelo editor', function (): void {
    $plan = Plan::query()->create(['name' => 'Lembrança', 'price_cents' => 2900, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $larger = Plan::query()->create(['name' => 'Eternidade', 'price_cents' => 9900, 'duration_days' => null, 'photo_limit' => null, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->create([
        'status' => CoupleSiteStatus::Active,
        'published_at' => now(),
        'expires_at' => null,
        'plan_id' => $plan->id,
    ]);

    Livewire::actingAs($site->user)
        ->test(CoupleSite::class, ['site' => $site, 'step' => 'publicar'])
        ->call('choosePlan', $larger->id);

    expect($site->fresh()->plan_id)->toBe($plan->id);
});

test('campo inválido segura a etapa e não chega à página no ar', function (): void {
    $site = CoupleSiteModel::factory()->create([
        'status' => CoupleSiteStatus::Active,
        'published_at' => now(),
        'expires_at' => null,
        'music_url' => 'https://example.com/musica',
    ]);

    Livewire::actingAs($site->user)
        ->test(CoupleSite::class, ['site' => $site, 'step' => 'publicar'])
        ->set('music_url', 'javascript:alert(1)')
        ->call('goToStep', 'capa')
        ->assertHasErrors('music_url')
        ->assertNoRedirect()
        ->call('save')
        ->assertHasErrors('music_url');

    expect($site->fresh()->music_url)->toBe('https://example.com/musica');
});

test('salvar sem plano avisa, e com plano oferece o pagamento', function (): void {
    $site = CoupleSiteModel::factory()->create(['plan_id' => null]);
    $plan = Plan::query()->create(['name' => 'Lembrança', 'price_cents' => 2900, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);

    Livewire::actingAs($site->user)
        ->test(CoupleSite::class, ['site' => $site, 'step' => 'publicar'])
        ->call('save')
        ->assertHasErrors('plan')
        ->assertSet('showPaymentModal', false)
        ->call('choosePlan', $plan->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('showPaymentModal', true);
});

test('sem plano o limite de fotos não é prometido', function (): void {
    $site = CoupleSiteModel::factory()->create(['plan_id' => null]);

    $this->actingAs($site->user)
        ->get(route('pages.edit', [$site, 'fotos']))
        ->assertSee('Escolha um plano para ver o limite de fotos')
        ->assertDontSee('Fotos ilimitadas no seu plano');
});

test('cada tipo tem três modelos e o inexistente cai no clássico', function (): void {
    foreach (config('public_site.templates') as $type => $models) {
        expect($models)->toHaveCount(3);

        foreach (array_keys($models) as $key) {
            $site = new CoupleSiteModel(['type' => $type, 'content' => ['template' => $key]]);

            expect($site->templateComponent())->toBe('public.templates.'.$type.'.'.$key);
        }
    }

    $unknown = new CoupleSiteModel(['type' => 'couple', 'content' => ['template' => 'nao-existe']]);

    expect($unknown->templateComponent())->toBe('public.templates.couple.classico');
});

test('plano define o limite de fotos do editor', function (): void {
    $user = User::factory()->create();
    $lembranca = Plan::query()->create(['name' => 'Lembrança', 'price_cents' => 2900, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $eternidade = Plan::query()->create(['name' => 'Eternidade', 'price_cents' => 9900, 'duration_days' => null, 'photo_limit' => null, 'features' => [], 'is_active' => true]);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => CoupleSiteModel::factory()->for($user)->create()]);

    $component->call('choosePlan', $lembranca->id);

    expect($component->instance()->remainingPhotos())->toBe(5);

    $component->call('choosePlan', $eternidade->id);
    expect($component->instance()->remainingPhotos())->toBeNull();
});

test('linha do tempo aceita adicionar, editar e remover capítulo', function (): void {
    $user = User::factory()->create();

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => CoupleSiteModel::factory()->for($user)->create()]);

    expect($component->instance()->previewSite()->timelineItems())->toHaveCount(3);

    $component->call('addTimelineItem')
        ->call('setText', 'timeline.3.title', 'Formatura')
        ->call('setText', 'timeline.3.date', 'Dezembro de 2026');

    $items = $component->instance()->previewSite()->timelineItems();

    expect($items)->toHaveCount(4)
        ->and($items[3]['title'])->toBe('Formatura')
        ->and($items[3]['date'])->toBe('Dezembro de 2026');

    $component->call('removeTimelineItem', 0);

    expect($component->instance()->previewSite()->timelineItems())->toHaveCount(3);
});

test('página sem pagamento pode ser excluída e com pagamento não', function (): void {
    $user = User::factory()->create();
    $livre = CoupleSiteModel::factory()->for($user)->create();
    $pago = CoupleSiteModel::factory()->for($user)->create();
    $plan = Plan::query()->create(['name' => 'Lembrança', 'price_cents' => 2900, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    Payment::query()->create([
        'user_id' => $user->id,
        'couple_site_id' => $pago->id,
        'plan_id' => $plan->id,
        'gateway' => PaymentGateway::AbacatePay,
        'status' => PaymentStatus::Pending,
        'amount_cents' => 2900,
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->call('deleteSite', $livre->id)
        ->call('deleteSite', $pago->id)
        ->assertHasErrors('delete');

    expect(CoupleSiteModel::query()->find($livre->id))->toBeNull()
        ->and(CoupleSiteModel::query()->find($pago->id))->not->toBeNull();
});

test('arquivo que não é imagem é recusado no upload automático', function (): void {
    Storage::fake('public');
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(CoupleSite::class, ['site' => CoupleSiteModel::factory()->for($user)->create()])
        ->set('photos', [UploadedFile::fake()->create('malicioso.php', 20, 'application/x-php')])
        ->call('uploadPhotosAutomatically')
        ->assertHasErrors(['photos.0']);
});

test('cada tipo traz textos e fotos próprios', function (): void {
    $site = new CoupleSiteModel(['type' => 'friendship']);
    expect($site->typeCopy('gallery_title'))->toBe('Perrengues e risadas')
        ->and($site->timelineItems()[0]['title'])->toBe('Como a turma se formou');

    $aniversario = new CoupleSiteModel(['type' => 'birthday']);
    expect($aniversario->typeCopy('gallery_title'))->toBe('Momentos da festa')
        ->and($aniversario->typePhotos())->not->toBe($site->typePhotos());
});

test('cada seção escolhe a própria foto do acervo', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $primeira = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['sort_order' => 1, 'disk' => 'public']);
    $segunda = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['sort_order' => 2, 'disk' => 'public']);

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('pickPhoto', 'timeline', 0)
        ->call('assignPhoto', $segunda->id);

    $content = $component->get('content');

    expect($content['photos__timeline__0'])->toBe((string) $segunda->id)
        ->and($component->get('pickingSection'))->toBeNull();

    // sem escolha, a galeria segue a ordem de envio
    expect($site->fresh()->load('photos')->sectionPhotoId('gallery', 0))->toBe($primeira->id);

    // seção desconhecida e foto de fora não entram
    $component->call('pickPhoto', 'invalida', 0)->call('pickPhoto', 'gallery', 0)->call('assignPhoto', 999_999);

    expect($component->get('content'))->not->toHaveKey('photos__gallery__0');
});

test('remover capítulo leva a foto dele e reindexa as seguintes', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $primeira = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['disk' => 'public']);
    $segunda = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['disk' => 'public']);

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('pickPhoto', 'timeline', 0)->call('assignPhoto', $primeira->id)
        ->call('pickPhoto', 'timeline', 1)->call('assignPhoto', $segunda->id)
        ->call('removeTimelineItem', 0);

    $content = $component->get('content');

    expect($content)->not->toHaveKey('photos__timeline__1')
        ->and($content['photos__timeline__0'])->toBe((string) $segunda->id);
});

test('dá para reordenar as fotos da galeria', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $primeira = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['sort_order' => 1, 'disk' => 'public']);
    $segunda = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['sort_order' => 2, 'disk' => 'public']);

    Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('movePhoto', $primeira->id, 1);

    expect($site->fresh()->load('photos')->photos->pluck('id')->all())
        ->toBe([$segunda->id, $primeira->id]);
});

test('enviar foto para a galeria não troca a capa da página', function (): void {
    Storage::fake('public');

    $site = CoupleSiteModel::factory()->create();
    $capaAntes = $site->coverImageUrl();

    CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['disk' => 'public', 'is_cover' => false]);

    expect($site->fresh()->load('photos')->coverImageUrl())->toBe($capaAntes);
});

test('primeira foto da galeria não vira capa', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $capaAntes = $site->coverImageUrl();

    Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->set('photos', [UploadedFile::fake()->image('foto.jpg')])
        ->call('uploadPhotosAutomatically');

    $site = $site->fresh()->load(['photos', 'coverPhoto']);

    expect($site->photos)->toHaveCount(1)
        ->and($site->photos->first()->is_cover)->toBeFalse()
        ->and($site->coverImageUrl())->toBe($capaAntes);
});

test('modelo salvo no formato antigo continua resolvendo', function (): void {
    $antigo = new CoupleSiteModel(['type' => 'friendship', 'content' => ['template' => 'confete']]);
    $mesmoTipo = new CoupleSiteModel(['type' => 'couple', 'content' => ['template' => 'polaroid']]);
    $novo = new CoupleSiteModel(['type' => 'friendship', 'content' => ['template' => 'birthday.convite']]);
    $inexistente = new CoupleSiteModel(['type' => 'couple', 'content' => ['template' => 'nao-existe']]);

    expect($antigo->templateComponent())->toBe('public.templates.birthday.confete')
        ->and($mesmoTipo->templateComponent())->toBe('public.templates.couple.polaroid')
        ->and($novo->templateComponent())->toBe('public.templates.birthday.convite')
        ->and($inexistente->templateComponent())->toBe('public.templates.couple.classico');
});

test('modelo antigo é normalizado no banco ao abrir o editor', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create([
        'type' => 'friendship',
        'content' => ['template' => 'confete'],
    ]);

    Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    expect($site->fresh()->content['template'])->toBe('birthday.confete');
});

test('chaves do conteúdo não usam ponto, para o Livewire não remontar o array', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['content' => ['template' => 'couple.polaroid']]);

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('setText', 'gallery.title', 'Nossas fotos')
        ->call('toggleSection', 'gallery');

    $chaves = array_keys($component->get('content'));

    expect($chaves)->each->not->toContain('.');
    expect($site->fresh()->content['template'])->toBe('couple.polaroid');
});

test('escolher um modelo grava e resolve o modelo escolhido', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['type' => 'couple', 'content' => []]);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    foreach (['couple.polaroid', 'birthday.convite', 'couple.classico'] as $modelo) {
        $component->call('setText', 'template', $modelo);

        expect($component->get('content')['template'])->toBe($modelo)
            ->and($component->instance()->previewSite()->templateComponent())->toBe('public.templates.'.$modelo)
            ->and($site->fresh()->content['template'])->toBe($modelo);
    }
});

test('a galeria não some depois de escolher uma foto', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $fotos = CoupleSitePhoto::factory()->count(3)->for($site, 'coupleSite')->create(['disk' => 'public']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    expect($component->instance()->previewSite()->galleryTiles(8, editable: false))->toHaveCount(3);

    $component->call('pickPhoto', 'gallery', 0)->call('assignPhoto', $fotos->last()->id);

    $depois = $component->instance()->previewSite()->galleryTiles(8, editable: false);

    expect($depois)->toHaveCount(3)
        ->and($depois[0]['id'])->toBe($fotos->last()->id);
});

test('upload usa o disco configurado e sobrevive a disco que nega checagem', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();

    $arquivo = resolve(FileService::class)->upload(
        UploadedFile::fake()->image('fundo.png'),
        $user->id,
        $site,
        'couple-sites/background',
    );

    expect($arquivo->disk)->toBe(config('filesystems.default'))
        ->and($arquivo->file_path)->toContain('couple-sites/background');
});

test('adicionar e remover foto da galeria', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->set('photos', [UploadedFile::fake()->image('uma.jpg'), UploadedFile::fake()->image('outra.jpg')])
        ->call('uploadPhotosAutomatically');

    expect($site->fresh()->photos)->toHaveCount(2);

    $primeira = $site->fresh()->photos->first();
    $component->call('deletePhoto', $primeira->id);

    expect($site->fresh()->photos)->toHaveCount(1)
        ->and($site->fresh()->photos->pluck('id'))->not->toContain($primeira->id);
});

test('remoção passa pela confirmação e só age em ação conhecida', function (): void {
    Storage::fake('public');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    $foto = CoupleSitePhoto::factory()->for($site, 'coupleSite')->create(['disk' => 'public']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    // pedir confirmação não remove nada
    $component->call('askConfirm', 'deletePhoto', (string) $foto->id, 'Remover?', 'Detalhe');
    expect($site->fresh()->photos)->toHaveCount(1)
        ->and($component->get('confirming'))->not->toBeNull();

    // ação fora da lista é ignorada
    $component->call('askConfirm', 'deleteSite', '1', 'x', 'y');
    expect($component->get('confirming')['action'])->toBe('deletePhoto');

    $component->call('confirmAction');
    expect($site->fresh()->photos)->toHaveCount(0)
        ->and($component->get('confirming'))->toBeNull();
});

test('seletor enxerga a foto recém-enviada e respeita o limite do plano', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $plano = Plan::query()->create(['name' => 'Essencial', 'price_cents' => 2490, 'duration_days' => 365, 'photo_limit' => 2, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $plano->id]);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    expect($component->instance()->remainingPhotos())->toBe(2);

    $component->call('pickPhoto', 'gallery', 0)
        ->set('photos', [UploadedFile::fake()->image('nova.jpg')])
        ->call('uploadPhotosAutomatically');

    // a foto nova já aparece para escolher, sem fechar o seletor
    expect($component->instance()->site->photos)->toHaveCount(1)
        ->and($component->instance()->remainingPhotos())->toBe(1);

    // o limite do plano barra o excedente
    $component->set('photos', [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')])
        ->call('uploadPhotosAutomatically')
        ->assertHasErrors('photos');

    expect($component->instance()->site->fresh()->photos)->toHaveCount(1);
});

test('envia várias fotos de uma vez', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $plano = Plan::query()->create(['name' => 'Premium', 'price_cents' => 6990, 'duration_days' => null, 'photo_limit' => 15, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $plano->id]);

    $arquivos = collect(range(1, 14))
        ->map(fn (int $i) => UploadedFile::fake()->image("foto-{$i}.jpg"))
        ->all();

    Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->set('photos', $arquivos);

    expect($site->fresh()->photos)->toHaveCount(14);
});

test('edição inline de título, nomes e mensagem grava na hora', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['title' => '', 'people_names' => [], 'message' => null]);

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('saveField', 'title', 'Ana & Gabriel')
        ->call('saveField', 'people_names', 'Ana, Gabriel')
        ->call('saveField', 'message', 'Nossa história')
        ->call('saveField', 'slug', 'tentativa-invalida');

    $site = $site->fresh();

    expect($site->title)->toBe('Ana & Gabriel')
        ->and($site->people_names)->toBe(['Ana', 'Gabriel'])
        ->and($site->message)->toBe('Nossa história')
        ->and($site->slug)->not->toBe('tentativa-invalida')
        ->and($component->get('title'))->toBe('Ana & Gabriel');
});

test('limite de upload respeita o que o PHP aceita', function (): void {
    expect(config()->integer('uploads.max_kilobytes'))
        ->toBeLessThanOrEqual(10240)
        ->toBeGreaterThan(0);

    // a regra do upload temporário do Livewire usa o mesmo teto
    expect(config('livewire.temporary_file_upload.rules'))
        ->toContain('max:'.config()->integer('uploads.max_kilobytes'));
});

test('galeria segue o limite do plano e libera vaga ao remover', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $plano = Plan::query()->create(['name' => 'Essencial', 'price_cents' => 2490, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $plano->id]);
    $fotos = CoupleSitePhoto::factory()->count(5)->for($site, 'coupleSite')->create(['disk' => 'local']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    // cheio: nada de espaço e a galeria mostra no máximo 5 posições
    expect($component->instance()->remainingPhotos())->toBe(0)
        ->and($component->instance()->previewSite()->gallerySlots(8))->toBe(5)
        ->and($component->instance()->previewSite()->galleryTiles(8, editable: false))->toHaveCount(5);

    // remover libera exatamente uma vaga
    $component->call('deletePhoto', $fotos->first()->id);

    expect($component->instance()->remainingPhotos())->toBe(1);

    // e dá para enviar de novo
    $component->set('photos', [UploadedFile::fake()->image('nova.jpg')]);

    expect($site->fresh()->photos)->toHaveCount(5)
        ->and($component->instance()->remainingPhotos())->toBe(0);
});

test('capítulos da linha do tempo seguem o teto do plano', function (): void {
    $user = User::factory()->create();
    $plano = Plan::query()->create(['name' => 'Essencial', 'price_cents' => 2490, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $plano->id]);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    // começa com 3 (padrão do tipo) e aceita chegar a 5
    $component->call('addTimelineItem')->call('addTimelineItem');

    expect($component->instance()->previewSite()->timelineItems())->toHaveCount(5);

    $component->call('addTimelineItem')->assertHasErrors('timeline');

    expect($component->instance()->previewSite()->timelineItems())->toHaveCount(5);
});

test('posição do recorte é salva e só aceita valor conhecido', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->call('setText', 'photos.gallery.0.pos', 'left top')
        ->call('setText', 'photos.timeline.1.pos', 'valor-invalido');

    $preview = $component->instance()->previewSite();

    expect($preview->sectionPhotoPosition('gallery', 0))->toBe('left top')
        ->and($preview->sectionPhotoPosition('timeline', 1))->toBe('center');
});

test('rascunho aceita campos vazios e salvar exige os obrigatórios', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['title' => '']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    // rascunho passa sem nada preenchido
    $component->call('saveDraft')->assertHasNoErrors();

    // salvar a página cobra o obrigatório
    $component->call('save')->assertHasErrors('title');
});

test('seção removida não é validada', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->create(['user_id' => $user->id]);

    $component = Livewire::actingAs($user)
        ->test(CoupleSite::class, ['site' => $site])
        ->set('title', 'Nossa história')
        ->set('slug', 'nossa-historia')
        ->set('main_date', '');

    // com o contador na página, a data é exigida na criação
    expect($component->instance()->previewSite()->sectionHidden('counter'))->toBeFalse();

    $component->call('toggleSection', 'counter');

    expect($component->instance()->previewSite()->sectionHidden('counter'))->toBeTrue();

    $component->call('save')->assertHasNoErrors('main_date');
});

test('tirar a foto de uma posição deixa a vaga vazia em vez de puxar outra', function (): void {
    Storage::fake('local');

    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create();
    CoupleSitePhoto::factory()->count(3)->for($site, 'coupleSite')->create(['disk' => 'local']);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site]);

    $component->call('clearSlot', 'gallery', 0);

    $vagas = $component->instance()->previewSite()->galleryTiles(8, editable: true);

    // a primeira fica em branco esperando o "+" e as outras não sobem de posição
    expect($vagas[0]['url'])->toBe('')
        ->and($vagas[1]['id'])->not->toBeNull()
        ->and($component->instance()->previewSite()->galleryTiles(8, editable: false))->toHaveCount(2);
});

test('o plano abre as vagas da galeria, sem o template limitar por cima', function (): void {
    $user = User::factory()->create();

    $essencial = Plan::query()->create(['name' => 'Essencial 5', 'price_cents' => 2490, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $premium = Plan::query()->create(['name' => 'Premium 15', 'price_cents' => 7490, 'duration_days' => 365, 'photo_limit' => 15, 'features' => [], 'is_active' => true]);

    $semPlano = CoupleSiteModel::factory()->for($user)->create(['plan_id' => null]);
    $comEssencial = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $essencial->id]);
    $comPremium = CoupleSiteModel::factory()->for($user)->create(['plan_id' => $premium->id]);

    // 4 é o número do mosaico: vale só para quem ainda não escolheu plano.
    expect($semPlano->gallerySlots(4))->toBe(4)
        ->and($comEssencial->gallerySlots(4))->toBe(5)
        ->and($comPremium->gallerySlots(4))->toBe(15)
        ->and($comPremium->galleryTiles(4, editable: true))->toHaveCount(15);
});

test('salvar página oferece o pagamento em vez de sair do editor', function (): void {
    $user = User::factory()->create();
    $plano = Plan::query()->create(['name' => 'Essencial ck', 'price_cents' => 2490, 'duration_days' => 365, 'photo_limit' => 5, 'features' => [], 'is_active' => true]);
    $site = CoupleSiteModel::factory()->for($user)->create([
        'plan_id' => $plano->id,
        'status' => CoupleSiteStatus::Draft,
    ]);

    $component = Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site])
        ->set('title', 'Festa da Ana')
        ->set('people_names', 'Ana')
        ->set('main_date', '2026-01-01')
        ->set('message', 'Mensagem da festa')
        ->set('music_url', 'https://open.spotify.com/track/1')
        ->set('slug', 'festa-da-ana')
        ->call('save');

    $component->assertHasNoErrors()
        ->assertSet('showPaymentModal', true)
        ->assertNoRedirect();

    // "Continuar editando" só fecha o modal.
    $component->call('keepEditing')->assertSet('showPaymentModal', false);

    // "Prosseguir" leva ao checkout do plano escolhido.
    // A URL usa route key criptografada com IV aleatório, então compara-se o caminho.
    $component->call('goToPayment')->assertRedirectContains('/pagamentos/');
});

test('página já publicada salva e volta para a prévia, sem falar de pagamento', function (): void {
    $user = User::factory()->create();
    $site = CoupleSiteModel::factory()->for($user)->create(['status' => CoupleSiteStatus::Active]);

    Livewire::actingAs($user)->test(CoupleSite::class, ['site' => $site])
        ->set('title', 'Festa da Ana')
        ->set('people_names', 'Ana')
        ->set('main_date', '2026-01-01')
        ->set('message', 'Mensagem da festa')
        ->set('music_url', 'https://open.spotify.com/track/1')
        ->set('slug', 'festa-da-ana-publicada')
        ->call('save')
        ->assertSet('showPaymentModal', false)
        ->assertRedirectContains('/paginas/previa/');
});

test('a etapa de fotos mostra os mesmos lugares da galeria do modelo', function (): void {
    foreach (config('public_site.templates') as $type => $models) {
        foreach (array_keys($models) as $model) {
            $site = CoupleSiteModel::factory()->create(['type' => $type, 'content' => ['template' => $type.'.'.$model]]);
            $html = (string) $this->actingAs($site->user)->get(route('pages.edit', [$site, 'fotos']))->assertOk()->getContent();

            [$form, $page] = explode('<section class="editor-page"', $html, 2);
            $slots = fn (string $part): int => mb_substr_count($part, "pickPhoto('gallery', ");

            expect($slots($form))->toBe($slots($page), $type.'.'.$model);
        }
    }
});
