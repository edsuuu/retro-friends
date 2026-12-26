<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Models\CoupleSite;
use App\Models\User;
use Database\Seeders\ScreensSeeder;
use Database\Seeders\Seeder001Roles;
use Database\Seeders\Seeder002AdminUser;
use Database\Seeders\Seeder004DemoPages;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

test('seeder de administrador sem senha configurada não troca a de quem já existe', function (): void {
    config(['app.admin_seed_password' => null]);
    $admin = User::factory()->create(['email' => 'admin@admin.com', 'password' => 'senha-do-dono']);

    $this->seed([Seeder001Roles::class, Seeder002AdminUser::class]);

    expect(Hash::check('senha-do-dono', $admin->fresh()->password))->toBeTrue()
        ->and($admin->fresh()->hasRole('Administrador'))->toBeTrue()
        ->and(User::query()->where('email', 'admin2@admin.com')->sole()->hasRole('Administrador'))->toBeTrue();
});

test('seeder de administrador grava a senha configurada no ambiente', function (): void {
    config(['app.admin_seed_password' => 'senha-do-ambiente']);
    $admin = User::factory()->create(['email' => 'admin@admin.com', 'password' => 'senha-antiga']);

    $this->seed([Seeder001Roles::class, Seeder002AdminUser::class]);

    expect(Hash::check('senha-do-ambiente', $admin->fresh()->password))->toBeTrue();
});

test('páginas demo gravam o endereço público que existe', function (): void {
    Storage::fake('local');

    $this->seed([Seeder001Roles::class, Seeder004DemoPages::class]);

    $sites = CoupleSite::query()->get();

    expect($sites)->toHaveCount(4);

    foreach ($sites as $site) {
        expect($site->public_url)->toBe(CoupleSite::publicUrlFor($site->user_id, $site->slug));
    }
});

test('seeder das telas não roda em produção', function (): void {
    $this->app->detectEnvironment(fn (): string => 'production');

    expect(fn () => (new ScreensSeeder)->run())->toThrow(RuntimeException::class)
        ->and(User::query()->count())->toBe(0);
});

test('seeder das telas cria uma página pública de cada tipo e o mapa das rotas', function (): void {
    Storage::fake('local');
    Http::fake();

    $this->seed(ScreensSeeder::class);

    expect(CoupleSite::query()->where('status', CoupleSiteStatus::Active)->distinct()->count('type'))->toBe(4);

    /** @var array<string, string> $routes */
    $routes = Storage::disk('local')->json('screens.json')['screens'];

    foreach (array_filter(array_keys($routes), fn (string $name): bool => str_starts_with($name, 'publica-')) as $name) {
        $this->get($routes[$name])->assertOk();
    }

    $this->actingAs(User::query()->where('email', 'cliente@example.com')->sole());

    foreach (['editor-modelo', 'editor-capa', 'editor-fotos', 'editor-momentos', 'editor-publicar', 'previa', 'compartilhar', 'checkout', 'checkout-fora-de-venda', 'checkout-preco-alterado', 'chamado'] as $name) {
        $this->get($routes[$name])->assertOk();
    }
});
