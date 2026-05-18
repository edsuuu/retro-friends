<?php

declare(strict_types=1);

namespace App\Filament\Resources\Accesses\Pages;

use App\Filament\Resources\Accesses\AccessResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

final class ManageAccesses extends ManageRecords
{
    protected static string $resource = AccessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nova role')
                ->using(function (array $data): Model {
                    /** @var array<string, mixed> $payload */
                    $payload = $data;
                    $permissions = AccessResource::permissionIdsFromActionData($payload);

                    unset($payload['permission_groups']);

                    $role = Role::query()->create($payload);
                    $role->syncPermissions($permissions);

                    return $role;
                }),
        ];
    }
}
