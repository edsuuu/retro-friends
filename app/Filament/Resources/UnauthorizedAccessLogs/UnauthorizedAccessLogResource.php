<?php

declare(strict_types=1);

namespace App\Filament\Resources\UnauthorizedAccessLogs;

use App\Filament\Resources\UnauthorizedAccessLogs\Pages\ManageUnauthorizedAccessLogs;
use App\Models\BlockedIp;
use App\Models\UnauthorizedAccessLog;
use App\Models\User;
use App\Services\Security\UserBlockService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

final class UnauthorizedAccessLogResource extends Resource
{
    protected static ?string $model = UnauthorizedAccessLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static ?string $navigationLabel = 'Acessos negados';

    protected static ?string $modelLabel = 'acesso negado';

    protected static ?string $pluralModelLabel = 'acessos negados';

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
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Data')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('ip')->label('IP')->searchable()->copyable(),
                TextColumn::make('user.email')->label('Usuário')->searchable()
                    ->placeholder('Anônimo'),
                TextColumn::make('method')->label('Método')->badge(),
                TextColumn::make('path')->label('Rota')->searchable()->limit(40)->tooltip(fn (UnauthorizedAccessLog $record): ?string => $record->url),
                TextColumn::make('status_code')->label('Status')->badge()
                    ->color(fn (?int $state): string => match ($state) {
                        401 => 'warning',
                        403 => 'danger',
                        419 => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('reason')->label('Motivo')->badge()->searchable(),
                TextColumn::make('browser')->label('Navegador')->toggleable(),
                TextColumn::make('platform')->label('Plataforma')->toggleable(),
                TextColumn::make('device')->label('Dispositivo')->toggleable(),
                IconColumn::make('is_bot')->label('Bot')->boolean()->toggleable(),
                TextColumn::make('country')->label('País')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status_code')->label('Status')->options([
                    '401' => '401 — Não autenticado',
                    '403' => '403 — Proibido',
                    '419' => '419 — CSRF',
                ]),
                SelectFilter::make('reason')->label('Motivo')->options([
                    'ip_blocked' => 'IP bloqueado',
                    'user_blocked' => 'Usuário bloqueado',
                    'unauthenticated' => 'Não autenticado',
                    'forbidden' => 'Proibido',
                    'csrf_token_mismatch' => 'CSRF inválido',
                    'unauthorized' => 'Não autorizado',
                ]),
                Filter::make('is_bot')->label('Apenas bots')
                    ->query(fn (Builder $query): Builder => $query->where('is_bot', true))
                    ->toggle(),
                Filter::make('authenticated')->label('Com usuário')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('user_id'))
                    ->toggle(),
            ])
            ->recordActions([
                Action::make('details')
                    ->label('Detalhes')
                    ->icon(Heroicon::OutlinedEye)
                    ->modalHeading('Detalhes do acesso')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fechar')
                    ->modalContent(fn (UnauthorizedAccessLog $record): Factory|View => view('filament.unauthorized-access-details', ['record' => $record])),
                Action::make('block_ip')
                    ->label('Bloquear IP')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->visible(fn (UnauthorizedAccessLog $record): bool => ! is_null($record->ip) && ! BlockedIp::query()->where('ip', $record->ip)->exists())
                    ->requiresConfirmation()
                    ->modalHeading(fn (UnauthorizedAccessLog $record): string => sprintf('Bloquear IP %s?', $record->ip))
                    ->modalDescription('O IP ficará bloqueado para qualquer requisição na aplicação.')
                    ->schema([
                        Textarea::make('reason')->label('Motivo (opcional)')->rows(3),
                    ])
                    ->action(function (UnauthorizedAccessLog $record, array $data): void {
                        if (is_null($record->ip)) {
                            return;
                        }

                        BlockedIp::query()->create([
                            'ip' => $record->ip,
                            'reason' => $data['reason'] ?? null,
                            'blocked_by_user_id' => Auth::id(),
                        ]);

                        Notification::make()
                            ->title(sprintf('IP %s bloqueado.', $record->ip))
                            ->success()
                            ->send();
                    }),
                Action::make('block_user')
                    ->label('Bloquear usuário')
                    ->icon(Heroicon::OutlinedUserMinus)
                    ->color('danger')
                    ->visible(fn (UnauthorizedAccessLog $record): bool => ! is_null($record->user) && ! $record->user->isBlocked())
                    ->requiresConfirmation()
                    ->modalHeading(fn (UnauthorizedAccessLog $record): string => sprintf('Bloquear usuário %s?', $record->user?->email))
                    ->modalDescription('O usuário será deslogado na próxima requisição e não poderá acessar a aplicação.')
                    ->schema([
                        Textarea::make('blocked_reason')->label('Motivo (opcional)')->rows(3),
                        Toggle::make('block_ips')
                            ->label('Bloquear também todos os IPs usados por este usuário')
                            ->default(true),
                    ])
                    ->action(function (UnauthorizedAccessLog $record, array $data, UserBlockService $service): void {
                        $user = $record->user;
                        if (! $user instanceof User) {
                            return;
                        }

                        $reason = $data['blocked_reason'] ?? null;
                        $result = $service->block(
                            $user,
                            is_string($reason) ? $reason : null,
                            (bool) ($data['block_ips'] ?? false),
                        );

                        $title = $result['blocked_ips'] > 0
                            ? sprintf('Usuário %s bloqueado. %d IP(s) também bloqueados.', $user->email, $result['blocked_ips'])
                            : sprintf('Usuário %s bloqueado.', $user->email);

                        Notification::make()->title($title)->success()->send();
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
            'index' => ManageUnauthorizedAccessLogs::route('/'),
        ];
    }
}
