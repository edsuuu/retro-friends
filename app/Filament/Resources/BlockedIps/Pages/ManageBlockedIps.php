<?php

declare(strict_types=1);

namespace App\Filament\Resources\BlockedIps\Pages;

use App\Filament\Resources\BlockedIps\BlockedIpResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

final class ManageBlockedIps extends ManageRecords
{
    protected static string $resource = BlockedIpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Bloquear novo IP'),
        ];
    }
}
