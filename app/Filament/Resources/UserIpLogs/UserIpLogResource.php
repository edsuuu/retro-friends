<?php

declare(strict_types=1);

namespace App\Filament\Resources\UserIpLogs;

use App\Filament\Resources\UserIpLogs\Pages\ManageUserIpLogs;
use App\Models\BlockedIp;
use App\Models\UserIpLog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

final class UserIpLogResource extends Resource
{
    protected static ?string $model = UserIpLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'IPs por usuário';

    protected static ?string $modelLabel = 'IP do usuário';

    protected static ?string $pluralModelLabel = 'IPs por usuário';

    protected static string|UnitEnum|null $navigationGroup = 'Segurança';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('last_seen_at', 'desc')
            ->columns([
                TextColumn::make('user.email')->label('Usuário')->searchable()->sortable(),
                TextColumn::make('ip')->label('IP')->searchable()->copyable(),
                TextColumn::make('browser')->label('Navegador')->toggleable(),
                TextColumn::make('platform')->label('Plataforma')->toggleable(),
                TextColumn::make('device')->label('Dispositivo')->toggleable(),
                TextColumn::make('country')->label('País')->toggleable(),
                IconColumn::make('is_bot')->label('Bot')->boolean()->toggleable(),
                TextColumn::make('login_count')->label('Logins')->sortable(),
                TextColumn::make('first_seen_at')->label('Primeiro acesso')->dateTime('d/m/Y H:i')->sortable()->toggleable(),
                TextColumn::make('last_seen_at')->label('Último acesso')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                Filter::make('ip_blocked')->label('IPs bloqueados')
                    ->query(fn (Builder $query): Builder => $query->whereIn('ip', BlockedIp::query()->select('ip')))
                    ->toggle(),
                Filter::make('ip_not_blocked')->label('IPs não bloqueados')
                    ->query(fn (Builder $query): Builder => $query->whereNotIn('ip', BlockedIp::query()->select('ip')))
                    ->toggle(),
            ])
            ->recordActions([
                Action::make('details')
                    ->label('Detalhes')
                    ->icon(Heroicon::OutlinedEye)
                    ->modalHeading('Detalhes do acesso')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fechar')
                    ->modalContent(fn (UserIpLog $record): Factory|View => view('filament.user-ip-log-details', ['record' => $record])),
                Action::make('block_ip')
                    ->label('Bloquear IP')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->visible(fn (UserIpLog $record): bool => ! BlockedIp::query()->where('ip', $record->ip)->exists())
                    ->requiresConfirmation()
                    ->modalHeading(fn (UserIpLog $record): string => sprintf('Bloquear IP %s?', $record->ip))
                    ->schema([
                        Textarea::make('reason')->label('Motivo (opcional)')->rows(3),
                    ])
                    ->action(function (UserIpLog $record, array $data): void {
                        BlockedIp::query()->create([
                            'ip' => $record->ip,
                            'reason' => $data['reason'] ?? sprintf('IP do usuário #%d', $record->user_id),
                            'blocked_by_user_id' => Auth::id(),
                        ]);

                        Notification::make()->title(sprintf('IP %s bloqueado.', $record->ip))->success()->send();
                    }),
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
            'index' => ManageUserIpLogs::route('/'),
        ];
    }
}
