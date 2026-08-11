<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::view('/memorias/{slug}', 'pages.public-site')->name('public-sites.show');

Route::view('/conta-bloqueada', 'pages.account-blocked')->name('account.blocked');

Route::post('/webhooks/abacatepay', PaymentWebhookController::class)
    ->middleware('webhook.abacatepay')
    ->name('webhooks.abacatepay');

Route::get('/oauth2/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/oauth2/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware(['auth'])->group(function (): void {
    Route::view('painel', 'client.dashboard')->name('dashboard');
    Route::view('paginas/criar', 'client.pages.create')->name('pages.create');
    Route::view('paginas/editar/{site}', 'client.pages.edit')->name('pages.edit');
    Route::view('paginas/previa/{site}', 'client.pages.preview')->name('pages.preview');
    Route::view('paginas/compartilhar/{site}', 'client.pages.share')->name('pages.share');
    Route::view('pagamentos', 'client.payments.index')->name('client.payments');
    Route::view('pagamento/{site}/{plano}', 'payments.checkout')->name('checkout');
});

require __DIR__.'/settings.php';
