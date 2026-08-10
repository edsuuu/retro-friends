<?php

declare(strict_types=1);

namespace App\Filament\Resources\AuditLogs;

use App\Enums\AuditLogEvent;
use App\Filament\Resources\AuditLogs\Pages\ManageAuditLogs;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

final class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static string|UnitEnum|null $navigationGroup = 'Segurança';

    protected static ?string $navigationLabel = 'Registros de segurança';

    protected static ?string $modelLabel = 'registro';

    protected static ?string $pluralModelLabel = 'registros';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('event')->label('Evento')->formatStateUsing(fn (AuditLogEvent $state): string => $state->label()),
            TextEntry::make('ip')->label('IP')->copyable(),
            TextEntry::make('user.name')->label('Usuário')->placeholder('—'),
            TextEntry::make('reason')->label('Motivo')->placeholder('—'),
            TextEntry::make('url')->label('URL')->placeholder('—')->columnSpanFull(),
            TextEntry::make('method')->label('Método')->placeholder('—'),
            TextEntry::make('status_code')->label('Status')->placeholder('—'),
            TextEntry::make('browser')->label('Navegador')->placeholder('—'),
            TextEntry::make('platform')->label('Plataforma')->placeholder('—'),
            TextEntry::make('login_count')->label('Acessos'),
            TextEntry::make('first_seen_at')->label('Primeiro acesso')->dateTime('d/m/Y H:i')->placeholder('—'),
            TextEntry::make('last_seen_at')->label('Último acesso')->dateTime('d/m/Y H:i')->placeholder('—'),
            TextEntry::make('expires_at')->label('Expira em')->dateTime('d/m/Y H:i')->placeholder('Sem expiração'),
            TextEntry::make('blockedBy.name')->label('Bloqueado por')->placeholder('—'),
            TextEntry::make('created_at')->label('Registrado em')->dateTime('d/m/Y H:i'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('event')
                    ->label('Evento')
                    ->badge()
                    ->formatStateUsing(fn (AuditLogEvent $state): string => $state->label())
                    ->color(fn (AuditLogEvent $state): string => match ($state) {
                        AuditLogEvent::IpBlocked => 'danger',
                        AuditLogEvent::UnauthorizedAccess => 'warning',
                        AuditLogEvent::UserIpSeen => 'success',
                    })
                    ->sortable(),
                TextColumn::make('ip')->label('IP')->searchable()->copyable(),
                TextColumn::make('user.name')->label('Usuário')->placeholder('—')->searchable(),
                TextColumn::make('reason')->label('Motivo')->placeholder('—')->limit(40)->tooltip(fn (AuditLog $record): ?string => $record->reason),
                TextColumn::make('path')->label('Caminho')->placeholder('—')->limit(30),
                TextColumn::make('login_count')->label('Acessos')->numeric()->sortable(),
                IconColumn::make('is_bot')->label('Bot')->boolean(),
                TextColumn::make('created_at')->label('Registrado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Evento')
                    ->options(fn (): array => collect(AuditLogEvent::cases())
                        ->mapWithKeys(fn (AuditLogEvent $case): array => [$case->value => $case->label()])
                        ->all()),
                Filter::make('active_block')
                    ->label('Somente bloqueios ativos')
                    ->query(fn (Builder $query): Builder => $query
                        ->where('event', AuditLogEvent::IpBlocked->value)
                        ->where(fn (Builder $inner): Builder => $inner
                            ->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now()))),
                Filter::make('bots')
                    ->label('Somente bots')
                    ->query(fn (Builder $query): Builder => $query->where('is_bot', true)),
            ])
            ->recordActions([
                ViewAction::make(),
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
            'index' => ManageAuditLogs::route('/'),
        ];
    }
}
