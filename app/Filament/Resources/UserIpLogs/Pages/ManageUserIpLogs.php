<?php

declare(strict_types=1);

namespace App\Filament\Resources\UserIpLogs\Pages;

use App\Filament\Resources\UserIpLogs\UserIpLogResource;
use Filament\Resources\Pages\ManageRecords;

final class ManageUserIpLogs extends ManageRecords
{
    protected static string $resource = UserIpLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
