<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use App\Models\CoupleSite;
use App\Models\Plan;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::view('/moments/{slug}', 'pages.public-site')->name('public-sites.show');

Route::get('/conta-bloqueada', fn (): Factory|View => view('pages.account-blocked', [
    'reason' => session('blocked_reason'),
]))->name('account.blocked');

Route::post('/webhooks/abacatepay', PaymentWebhookController::class)
    ->middleware('webhook.abacatepay')
    ->name('webhooks.abacatepay');

Route::get('/oauth2/google', [GoogleAuthController::class, 'redirect'])->middleware('guest')->name('auth.google.redirect');
Route::get('/oauth2/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest')->name('auth.google.callback');

Route::middleware(['auth'])->group(function (): void {
    Route::view('painel', 'client.dashboard')->name('dashboard');

    Route::prefix('paginas')->name('pages.')->group(function (): void {
        Route::view('criar', 'client.pages.create')->name('create');
        Route::get('{site}/editar', fn (CoupleSite $site): Factory|View => view('client.pages.edit', ['site' => $site]))->name('edit');
        Route::get('{site}/previa', fn (CoupleSite $site): Factory|View => view('client.pages.preview', ['site' => $site]))->name('preview');
        Route::get('{site}/compartilhar', fn (CoupleSite $site): Factory|View => view('client.pages.share', ['site' => $site]))->name('share');
    });

    Route::view('pagamentos', 'client.payments.index')->name('client.payments');
    Route::get('pagamento/{site}/{plano}', fn (CoupleSite $site, Plan $plano): Factory|View => view('payments.checkout', [
        'site' => $site,
        'plan' => $plano,
    ]))->name('checkout');
});

require __DIR__.'/settings.php';
