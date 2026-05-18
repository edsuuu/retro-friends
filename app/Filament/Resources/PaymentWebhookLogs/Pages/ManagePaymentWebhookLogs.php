<?php

declare(strict_types=1);

namespace App\Filament\Resources\PaymentWebhookLogs\Pages;

use App\Filament\Resources\PaymentWebhookLogs\PaymentWebhookLogResource;
use Filament\Resources\Pages\ManageRecords;

final class ManagePaymentWebhookLogs extends ManageRecords
{
    protected static string $resource = PaymentWebhookLogResource::class;
}
