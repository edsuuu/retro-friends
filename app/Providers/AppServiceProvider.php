<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\CoupleSite;
use App\Models\Plan;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Payments\Contracts\GatewayClientInterface;
use App\Services\Payments\Contracts\WebhookGatewayInterface;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayClient;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayWebhookHandler;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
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
     * O upload temporário do Livewire tem regra própria: sem ajustá-la ela promete 5MB mesmo
     * quando o PHP aceita menos, e o arquivo maior estoura sem mensagem clara. O gate do Log
     * Viewer abre em local mesmo sem login, para não exigir a role Administrador só para ler log.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        config([
            'livewire.temporary_file_upload.rules' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:'.config()->integer('uploads.max_kilobytes'),
            ],
        ]);

        // É o único e-mail que o Laravel manda com o visual dele; os outros já usam o layout do site.
        ResetPassword::toMailUsing(fn (mixed $user, string $token): MailMessage => (new MailMessage)
            ->subject(__('Crie uma senha nova'))
            ->view('emails.reset-password', [
                'resetUrl' => route('password.reset', ['token' => $token, 'email' => $user instanceof User ? $user->getEmailForPasswordReset() : null]),
                'minutes' => config()->integer('auth.passwords.users.expire'),
            ]));

        Route::model('site', CoupleSite::class);
        Route::model('plano', Plan::class);
        Route::model('ticket', Ticket::class);

        Gate::define('viewLogViewer', fn (?User $user): Response => App::environment('local') || $user?->hasRole('Administrador')
            ? Response::allow()
            : Response::deny(__('This action is unauthorized.')));

        Gate::define('viewDesignSystem', fn (?User $user): bool => ! app()->isProduction() || $user?->hasRole('Administrador') === true);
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
