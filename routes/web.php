<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.landing')->name('home');

Route::view('{userId}/memorias/{slug}', 'pages.public-site')
    ->whereNumber('userId')
    ->name('public-sites.show');

Route::prefix('modelos')->name('templates.')->group(function (): void {
    Route::view('/', 'templates.index')->name('index');
    Route::view('{tipo}/{modelo}', 'templates.show')->name('show');
});

Route::view('/conta-bloqueada', 'pages.account-blocked')->name('account.blocked');

Route::view('design-system', 'design-system')->middleware('can:viewDesignSystem')->name('design-system');

Route::get('/oauth2/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/oauth2/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware(['auth'])->group(function (): void {
    Route::view('painel', 'client.dashboard')->name('dashboard');
    Route::prefix('pagamentos')->group(function (): void {
        Route::view('/', 'client.payments.index')->name('client.payments');
        Route::view('{site}/{plano}', 'payments.checkout')->name('checkout');
    });

    Route::prefix('paginas')->name('pages.')->group(function (): void {
        Route::view('criar', 'client.pages.create')->name('create');
        Route::view('editar/{site}/{etapa?}', 'client.pages.edit')
            ->whereIn('etapa', ['modelo', 'capa', 'fotos', 'momentos', 'publicar'])
            ->name('edit');
        Route::view('previa/{site}', 'client.pages.preview')->name('preview');
        Route::view('compartilhar/{site}', 'client.pages.share')->name('share');
    });

    Route::prefix('ajuda')->name('tickets.')->group(function (): void {
        Route::view('/', 'client.tickets.index')->name('index');
        Route::view('{ticket}', 'client.tickets.show')->name('show');
    });
});

require __DIR__.'/settings.php';
