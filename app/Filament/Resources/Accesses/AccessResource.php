<?php

declare(strict_types=1);

namespace App\Filament\Resources\Accesses;

use App\Filament\Resources\Accesses\Pages\ManageAccesses;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use UnitEnum;

final class AccessResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $slug = 'acessos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static ?string $navigationLabel = 'Acessos';

    protected static ?string $modelLabel = 'acesso';

    protected static ?string $pluralModelLabel = 'acessos';

    protected static string|UnitEnum|null $navigationGroup = 'Segurança';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dados da role')
                ->schema([
                    TextInput::make('name')
                        ->label('Nome')
                        ->required()
                        ->maxLength(255)
                        ->unique(table: 'roles', column: 'name', ignoreRecord: true),
                    Hidden::make('guard_name')
                        ->default(self::guardName()),
                ])
                ->columns(2),

            Section::make('Permissões')
                ->description(fn (Get $get): string => sprintf(
                    '%d atribuídas de %d permissões cadastradas.',
                    self::selectedPermissionsCount($get),
                    self::permissionsCount(),
                ))
                ->schema(self::permissionGroupComponents())
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permissions')
                    ->label('Permissões')
                    ->state(fn (Role $record): array => self::permissionsSummary($record))
                    ->bulleted()
                    ->listWithLineBreaks()
                    ->placeholder('Nenhuma permissão'),
                TextColumn::make('permissions_count')
                    ->counts('permissions')
                    ->label('Atribuídas')
                    ->sortable(),
                TextColumn::make('permissions_total')
                    ->label('Total')
                    ->state(fn (Role $record): int => self::permissionsCount($record->guard_name))
                    ->sortable(false),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data, Role $record): array => [
                        ...$data,
                        'permission_groups' => self::permissionGroupState($record),
                    ])
                    ->using(function (array $data, Model $record): void {
                        /** @var array<string, mixed> $payload */
                        $payload = $data;
                        $permissions = self::permissionIdsFromData($payload);

                        unset($payload['permission_groups']);

                        $record->update($payload);

                        if ($record instanceof Role) {
                            $record->syncPermissions($permissions);
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAccesses::route('/'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int, int>
     */
    public static function permissionIdsFromActionData(array $data): array
    {
        return self::permissionIdsFromData($data);
    }

    /**
     * @return array<int, Section|Text>
     */
    private static function permissionGroupComponents(): array
    {
        $permissionsByGroup = self::permissionsByGroup();

        if ($permissionsByGroup->isEmpty()) {
            return [
                Text::make('Nenhuma permissão cadastrada para atribuir.'),
            ];
        }

        return $permissionsByGroup
            ->map(fn (Collection $permissions, string $group): Section => self::permissionGroupSection($group, $permissions))
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Permission>  $permissions
     */
    private static function permissionGroupSection(string $group, Collection $permissions): Section
    {
        $groupKey = self::permissionGroupKey($group);

        return Section::make(fn (Get $get): string => sprintf(
            '%s (%d/%d)',
            $group,
            count($get->array('permission_groups.'.$groupKey)),
            $permissions->count(),
        ))
            ->schema([
                CheckboxList::make('permission_groups.'.$groupKey)
                    ->label('Permissões')
                    ->options($permissions->mapWithKeys(function (Permission $permission): array {
                        /** @var int|string $permissionId */
                        $permissionId = $permission->getKey();

                        return [(string) $permissionId => $permission->name];
                    })->all())
                    ->bulkToggleable()
                    ->columns(2)
                    ->live(),
            ])
            ->collapsible();
    }

    /**
     * @return Collection<string, Collection<int, Permission>>
     */
    private static function permissionsByGroup(?string $guardName = null): Collection
    {
        /** @var Collection<int, Permission> $permissions */
        $permissions = Permission::query()
            ->where('guard_name', $guardName ?? self::guardName())
            ->orderBy('group')
            ->orderBy('name')
            ->get();

        /** @var Collection<string, Collection<int, Permission>> $grouped */
        $grouped = $permissions->groupBy(fn (Permission $permission): string => self::permissionGroup($permission));

        return $grouped;
    }

    private static function permissionGroup(Permission $permission): string
    {
        $group = $permission->getAttribute('group');

        return is_string($group) && filled($group) ? $group : 'Geral';
    }

    private static function permissionGroupKey(string $group): string
    {
        $slug = Str::slug(Str::transliterate($group, strict: true));

        return ($slug !== '' ? $slug : 'geral').'_'.mb_substr(md5($group), 0, 8);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private static function permissionGroupState(Role $role): array
    {
        $role->loadMissing('permissions');

        $state = [];

        foreach (self::permissionsByGroup($role->guard_name) as $group => $permissions) {
            $permissionIds = $permissions->pluck('id')->map(fn (mixed $id): string => self::permissionIdToString($id));

            $state[self::permissionGroupKey($group)] = $role->permissions
                ->whereIn('id', $permissionIds)
                ->pluck('id')
                ->map(fn (mixed $id): string => self::permissionIdToString($id))
                ->values()
                ->all();
        }

        return $state;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int, int>
     */
    private static function permissionIdsFromData(array $data): array
    {
        $permissionGroups = $data['permission_groups'] ?? [];

        if (! is_array($permissionGroups)) {
            return [];
        }

        $permissionIds = [];

        foreach ($permissionGroups as $permissions) {
            if (! is_array($permissions)) {
                continue;
            }

            foreach ($permissions as $permissionId) {
                if (is_numeric($permissionId)) {
                    $permissionIds[] = (int) $permissionId;
                }
            }
        }

        return array_values(array_unique($permissionIds));
    }

    private static function selectedPermissionsCount(Get $get): int
    {
        $permissionGroups = $get->array('permission_groups');
        $count = 0;

        foreach ($permissionGroups as $permissions) {
            if (is_array($permissions)) {
                $count += count($permissions);
            }
        }

        return $count;
    }

    private static function permissionsCount(?string $guardName = null): int
    {
        return Permission::query()
            ->where('guard_name', $guardName ?? self::guardName())
            ->count();
    }

    /**
     * @return array<int, string>
     */
    private static function permissionsSummary(Role $role): array
    {
        $role->loadMissing('permissions');

        $summary = [];

        foreach (self::permissionsByGroup($role->guard_name) as $group => $permissions) {
            $assignedPermissions = $role->permissions
                ->whereIn('id', $permissions->pluck('id'))
                ->sortBy('name')
                ->values();

            if ($assignedPermissions->isEmpty()) {
                continue;
            }

            if ($assignedPermissions->count() === $permissions->count()) {
                $summary[] = $group;

                continue;
            }

            foreach ($assignedPermissions as $permission) {
                $summary[] = sprintf('%s: %s', $group, $permission->name);
            }
        }

        return $summary;
    }

    private static function guardName(): string
    {
        $guardName = config('auth.defaults.guard');

        return is_string($guardName) && $guardName !== '' ? $guardName : 'web';
    }

    private static function permissionIdToString(mixed $id): string
    {
        return is_int($id) || is_string($id) ? (string) $id : '';
    }
}
