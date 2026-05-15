<?php

declare(strict_types=1);

namespace App\Filament\Resources\PaymentWebhookLogs\Pages;

use App\Filament\Resources\PaymentWebhookLogs\PaymentWebhookLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

final class ManagePaymentWebhookLogs extends ManageRecords
{
    protected static string $resource = PaymentWebhookLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
