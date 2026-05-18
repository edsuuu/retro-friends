<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use App\Services\Security\UserBlockService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

final class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Usuários';

    protected static ?string $modelLabel = 'usuário';

    protected static ?string $pluralModelLabel = 'usuários';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(120),
            TextInput::make('email')->label('E-mail')->email()->required()->maxLength(255),
            TextInput::make('password')
                ->label('Senha')
                ->password()
                ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->required(fn (string $operation): bool => $operation === 'create'),
            Select::make('roles')
                ->label('Papéis/Funções')
                ->relationship('roles', 'name')
                ->multiple()
                ->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                IconColumn::make('blocked_at')->label('Bloqueado')->boolean()
                    ->trueIcon(Heroicon::OutlinedNoSymbol)
                    ->trueColor('danger')
                    ->falseIcon(Heroicon::OutlinedCheckCircle)
                    ->falseColor('success'),
                TextColumn::make('ip_logs_count')->counts('ipLogs')->label('IPs')->sortable(),
                TextColumn::make('created_at')->label('Cadastro')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('couple_sites_count')->counts('coupleSites')->label('Páginas')->sortable(),
            ])
            ->filters([
                Filter::make('blocked')->label('Apenas bloqueados')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('blocked_at'))
                    ->toggle(),
            ])
            ->recordActions([
                Action::make('block')
                    ->label('Bloquear')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->visible(fn (User $record): bool => ! $record->isBlocked())
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('blocked_reason')->label('Motivo (opcional)')->rows(3),
                        Toggle::make('block_ips')
                            ->label('Bloquear também os IPs usados por este usuário')
                            ->helperText(fn (User $record): string => sprintf(
                                'O usuário usou %d IP(s) distintos.',
                                $record->ipLogs()->distinct('ip')->count('ip')
                            ))
                            ->default(true),
                    ])
                    ->action(function (User $record, array $data, UserBlockService $service): void {
                        $reason = $data['blocked_reason'] ?? null;
                        $result = $service->block(
                            $record,
                            is_string($reason) ? $reason : null,
                            (bool) ($data['block_ips'] ?? false),
                        );

                        $title = $result['blocked_ips'] > 0
                            ? sprintf('Usuário bloqueado. %d IP(s) também bloqueados.', $result['blocked_ips'])
                            : 'Usuário bloqueado.';

                        Notification::make()->title($title)->success()->send();
                    }),
                Action::make('unblock')
                    ->label('Desbloquear')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (User $record): bool => $record->isBlocked())
                    ->requiresConfirmation()
                    ->action(function (User $record, UserBlockService $service): void {
                        $service->unblock($record);

                        Notification::make()->title('Usuário desbloqueado.')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
        ];
    }
}
