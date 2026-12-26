<?php

declare(strict_types=1);

use App\Enums\CoupleSiteType;
use App\Filament\Pages\SiteContentPage;
use App\Models\CoupleSite;
use App\Models\SiteContent;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

function siteContentUser(string $role): User
{
    return User::factory()->create()->assignRole(Role::findOrCreate($role));
}

test('só administrador abre a página de conteúdo', function (): void {
    $this->actingAs(siteContentUser('Cliente'))->get(SiteContentPage::getUrl())->assertForbidden();

    expect(SiteContentPage::canAccess())->toBeFalse();
    Livewire::test(SiteContentPage::class)->assertForbidden();

    $this->actingAs(siteContentUser('Administrador'))->get(SiteContentPage::getUrl())
        ->assertOk()
        ->assertSee('Conteúdo do site');
});

test('tabela vazia devolve o padrão', function (): void {
    expect(SiteContent::query()->count())->toBe(0)
        ->and(SiteContent::value('landing.hero.title'))->toBe(config('site_content.landing.hero.title'))
        ->and(SiteContent::value('landing'))->toBe(config('site_content.landing'))
        ->and(SiteContent::value('landing.nao.existe'))->toBeNull();
});

test('salvar um título muda a página inicial e grava só o que mudou', function (): void {
    $this->get(route('home'))->assertSee(config('site_content.landing.hero.title'));

    $this->actingAs(siteContentUser('Administrador'));

    Livewire::test(SiteContentPage::class)
        ->fillForm(['landing.hero.title' => 'Título escrito no painel <b>'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SiteContent::query()->pluck('key')->all())->toBe(['landing.hero.title']);

    $this->get(route('home'))
        ->assertSee('Título escrito no painel <b>')
        ->assertDontSee(config('site_content.landing.hero.title'));
});

test('campo em branco volta ao padrão', function (): void {
    SiteContent::factory()->create(['key' => 'landing.hero.title', 'value' => 'Título antigo']);
    expect(SiteContent::value('landing.hero.title'))->toBe('Título antigo');

    $this->actingAs(siteContentUser('Administrador'));

    Livewire::test(SiteContentPage::class)
        ->fillForm(['landing.hero.title' => ''])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SiteContent::query()->count())->toBe(0)
        ->and(SiteContent::value('landing.hero.title'))->toBe(config('site_content.landing.hero.title'));
});

test('texto por tipo vale na página que ainda não tem o do cliente', function (): void {
    SiteContent::factory()->create(['key' => 'types.couple.gallery_title', 'value' => 'Fotos nossas']);

    expect(CoupleSite::example(CoupleSiteType::Couple, 'classico')->typeCopy('gallery_title'))->toBe('Fotos nossas')
        ->and(CoupleSite::example(CoupleSiteType::Friendship, 'classico')->typeCopy('gallery_title'))->toBe('Perrengues e risadas');
});

test('o rodapé só mostra link com endereço', function (): void {
    $this->get(route('home'))->assertDontSee('Privacidade')->assertDontSee('href="#"', false);

    SiteContent::factory()->create(['key' => 'footer.links', 'value' => [
        ['label' => 'Privacidade', 'url' => 'https://example.com/privacidade'],
        ['label' => 'Termos', 'url' => null],
    ]]);

    $this->get(route('home'))->assertSee('https://example.com/privacidade')->assertDontSee('Termos');
});

test('endereço que não é web nem e-mail é recusado', function (string $address): void {
    $this->actingAs(siteContentUser('Administrador'));

    Livewire::test(SiteContentPage::class)
        ->fillForm(['footer.support' => $address])
        ->call('save')
        ->assertHasFormErrors(['footer.support']);

    expect(SiteContent::query()->count())->toBe(0);
})->with(['javascript:alert(1)', 'ajuda', 'https://', "javascript:alert(1)//https://example.com\nhttps://example.com"]);

test('a conta bloqueada mostra o suporte quando ele foi configurado', function (): void {
    $this->get(route('account.blocked'))->assertOk()->assertDontSee('Falar com o suporte');

    SiteContent::factory()->create(['key' => 'footer.support', 'value' => 'https://example.com/suporte']);

    $this->get(route('account.blocked'))->assertSee('https://example.com/suporte');
});
