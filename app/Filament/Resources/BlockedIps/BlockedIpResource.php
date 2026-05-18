<?php

declare(strict_types=1);

namespace App\Filament\Resources\BlockedIps;

use App\Filament\Resources\BlockedIps\Pages\ManageBlockedIps;
use App\Models\BlockedIp;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

final class BlockedIpResource extends Resource
{
    protected static ?string $model = BlockedIp::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNoSymbol;

    protected static ?string $navigationLabel = 'IPs bloqueados';

    protected static ?string $modelLabel = 'IP bloqueado';

    protected static ?string $pluralModelLabel = 'IPs bloqueados';

    protected static string|UnitEnum|null $navigationGroup = 'Segurança';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('ip')->label('Endereço IP')->required()->maxLength(45),
            Textarea::make('reason')->label('Motivo')->rows(3)->maxLength(1000),
            DateTimePicker::make('expires_at')->label('Expira em')
                ->helperText('Deixe em branco para bloqueio permanente.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ip')->label('IP')->searchable()->copyable(),
                TextColumn::make('reason')->label('Motivo')->limit(60)->searchable(),
                TextColumn::make('blockedBy.email')->label('Bloqueado por')->toggleable(),
                TextColumn::make('expires_at')->label('Expira em')->dateTime('d/m/Y H:i')
                    ->placeholder('Permanente')
                    ->sortable(),
                TextColumn::make('created_at')->label('Criado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->label('Desbloquear'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Desbloquear selecionados'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBlockedIps::route('/'),
        ];
    }
}
