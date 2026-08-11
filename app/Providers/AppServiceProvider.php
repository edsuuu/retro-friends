<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\CoupleSite;
use App\Models\Plan;
use App\Models\User;
use App\Services\Payments\Contracts\GatewayClientInterface;
use App\Services\Payments\Contracts\WebhookGatewayInterface;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayClient;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayWebhookHandler;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Override;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        $this->app->bind(GatewayClientInterface::class, AbacatePayClient::class);
        $this->app->bind(WebhookGatewayInterface::class, AbacatePayWebhookHandler::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        // O upload temporário do Livewire tem regra própria: sem isso ela promete 5MB
        // mesmo quando o PHP aceita menos, e o arquivo maior estoura sem mensagem clara.
        config([
            'livewire.temporary_file_upload.rules' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:'.upload_max_kilobytes(),
            ],
        ]);

        Route::model('site', CoupleSite::class);
        Route::model('plano', Plan::class);

        // Em desenvolvimento local basta estar logado: ler log não pode depender de alguém
        // com a role certa. Fora de local a exigência continua sendo Administrador, e o
        // require_auth_in_production do próprio pacote segura como segunda trava.
        Gate::define('viewLogViewer', fn (User $user): Response => App::environment('local') || $user->hasRole('Administrador')
            ? Response::allow()
            : Response::deny(__('This action is unauthorized.')));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    private function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
