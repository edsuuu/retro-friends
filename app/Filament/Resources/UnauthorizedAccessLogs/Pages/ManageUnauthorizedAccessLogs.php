<?php

declare(strict_types=1);

namespace App\Filament\Resources\UnauthorizedAccessLogs\Pages;

use App\Filament\Resources\UnauthorizedAccessLogs\UnauthorizedAccessLogResource;
use Filament\Resources\Pages\ManageRecords;

final class ManageUnauthorizedAccessLogs extends ManageRecords
{
    protected static string $resource = UnauthorizedAccessLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
