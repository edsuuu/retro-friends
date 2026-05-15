<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use App\Models\CoupleSite;
use App\Models\Plan;
use App\Services\Payments\Webhooks\PaymentWebhookService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.landing')->name('home');
Route::view('/p/{slug}', 'pages.public-site')->name('public-sites.show');

Route::post('/webhooks/abacatepay', function (Request $request, PaymentWebhookService $service) {
    $request->headers->set('Accept', 'application/json');
    $request->headers->set('Content-Type', 'application/json');

    return app(PaymentWebhookController::class)($request, $service);
})->name('webhooks.abacatepay');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('guest')->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest')->name('auth.google.callback');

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
