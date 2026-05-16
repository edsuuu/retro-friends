<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use App\Models\CoupleSite;
use App\Models\Plan;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.landing')->name('home');
Route::view('/p/{slug}', 'pages.public-site')->name('public-sites.show');

Route::post('/webhooks/abacatepay', PaymentWebhookController::class)
    ->middleware('webhook.abacatepay')
    ->name('webhooks.abacatepay');

Route::get('/oauth2/google', [GoogleAuthController::class, 'redirect'])->middleware('guest')->name('auth.google.redirect');
Route::get('/oauth2/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest')->name('auth.google.callback');

Route::middleware(['auth'])->group(function (): void {
    Route::view('dashboard', 'client.dashboard')->name('dashboard');
    Route::view('pages/create', 'client.pages.create')->name('pages.create');
    Route::get('pages/{site}/edit', fn (CoupleSite $site): Factory|View => view('client.pages.edit', ['site' => $site]))->name('pages.edit');
    Route::get('pages/{site}/preview', fn (CoupleSite $site): Factory|View => view('client.pages.preview', ['site' => $site]))->name('pages.preview');
    Route::get('pages/{site}/share', fn (CoupleSite $site): Factory|View => view('client.pages.share', ['site' => $site]))->name('pages.share');
    Route::view('payments', 'client.payments.index')->name('client.payments');
    Route::get('checkout/{site}/{plan}', fn (CoupleSite $site, Plan $plan): Factory|View => view('payments.checkout', [
        'site' => $site,
        'plan' => $plan,
    ]))->name('checkout');
});

require __DIR__.'/settings.php';
