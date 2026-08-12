<?php

declare(strict_types=1);

use App\Http\Controllers\Webhooks\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/abacatepay', PaymentWebhookController::class)
    ->middleware('webhook.abacatepay')
    ->name('webhooks.abacatepay');
