<?php

declare(strict_types=1);

namespace App\Filament\Resources\Plans;

use App\Enums\PlanType;
use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Models\Plan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static ?string $navigationLabel = 'Planos';

    protected static ?string $modelLabel = 'plano';

    protected static ?string $pluralModelLabel = 'planos';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(120),
            Select::make('type')
                ->label('Tipo')
                ->options(self::enumOptions(PlanType::cases()))
                ->required(),
            TextInput::make('price_cents')
                ->label('Preço')
                ->prefix('R$')
                ->numeric()
                ->required()
                ->formatStateUsing(fn (mixed $state): ?string => is_numeric($state) ? number_format((int) $state / 100, 2, '.', '') : null)
                ->dehydrateStateUsing(fn (mixed $state): int => is_numeric($state) ? (int) round((float) (string) $state * 100) : 0),
            TextInput::make('duration_days')->label('Duração em dias')->numeric()->nullable()->minValue(1),
            TextInput::make('photo_limit')->label('Limite de fotos')->numeric()->nullable()->minValue(1),
            KeyValue::make('features')->label('Benefícios')->keyLabel('Item')->valueLabel('Descrição'),
            Toggle::make('is_active')->label('Ativo')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('type')->label('Tipo')->formatStateUsing(fn (PlanType $state): string => $state->label()),
                TextColumn::make('price_cents')->label('Preço')->formatStateUsing(fn (int $state): string => 'R$ '.number_format($state / 100, 2, ',', '.'))->sortable(),
                TextColumn::make('duration_days')->label('Duração')->formatStateUsing(fn (?int $state): string => $state ? $state.' dias' : 'Sem expiração'),
                TextColumn::make('photo_limit')->label('Limite de fotos')->formatStateUsing(fn (?int $state, Plan $record): string => (string) ($state ?: $record->photoLimit())),
                IconColumn::make('is_active')->label('Ativo')->boolean(),
            ])
            ->recordActions([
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
            'index' => ManagePlans::route('/'),
        ];
    }

    /**
     * @param  array<int, BackedEnum>  $cases
     * @return array<string, string>
     */
    private static function enumOptions(array $cases): array
    {
        $options = [];

        foreach ($cases as $case) {
            $label = method_exists($case, 'label') ? $case->label() : (string) $case->value;
            $options[(string) $case->value] = is_string($label) ? $label : (string) $case->value;
        }

        return $options;
    }
}
