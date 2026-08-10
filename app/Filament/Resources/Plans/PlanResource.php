<?php

declare(strict_types=1);

namespace App\Filament\Resources\Plans;

use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Models\Plan;
use App\Services\Payments\Gateways\AbacatePay\AbacatePayProductService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Log;
use Throwable;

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
            TextInput::make('price_cents')
                ->label('Preço')
                ->prefix('R$')
                ->numeric()
                ->step(0.01)
                ->required()
                ->minValue(0.01)
                ->maxValue(100)
                ->helperText('Valor máximo permitido: R$ 100,00')
                ->formatStateUsing(fn (mixed $state): ?string => is_numeric($state) ? number_format((int) $state / 100, 2, '.', '') : null)
                ->dehydrateStateUsing(fn (mixed $state): int => is_numeric($state) ? (int) round((float) (string) $state * 100) : 0),
            TextInput::make('duration_days')->label('Duração em dias')->numeric()->nullable()->minValue(1)
                ->helperText('Deixe vazio para plano sem expiração.'),
            TextInput::make('photo_limit')->label('Limite de fotos')->numeric()->required()->minValue(1)->default(5),
            KeyValue::make('features')->label('Benefícios')->keyLabel('Item')->valueLabel('Descrição'),
            Toggle::make('is_active')->label('Ativo')->default(true),
            Toggle::make('highlight')->label('Destacar como popular na landing')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('price_cents')
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('price_cents')->label('Preço')->formatStateUsing(fn (int $state): string => 'R$ '.number_format($state / 100, 2, ',', '.'))->sortable(),
                TextColumn::make('duration_days')->label('Duração')->formatStateUsing(fn (?int $state): string => $state ? $state.' dias' : 'Sem expiração'),
                TextColumn::make('photo_limit')->label('Fotos')->numeric(),
                TextColumn::make('sync_status')
                    ->label('Sincronização')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Plan::SYNC_STATUS_SYNCED => 'Sincronizado',
                        Plan::SYNC_STATUS_PENDING => 'Pendente',
                        Plan::SYNC_STATUS_FAILED => 'Falhou',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Plan::SYNC_STATUS_SYNCED => 'success',
                        Plan::SYNC_STATUS_PENDING => 'warning',
                        Plan::SYNC_STATUS_FAILED => 'danger',
                        default => 'gray',
                    })
                    ->tooltip(fn (Plan $record): ?string => $record->sync_error),
                IconColumn::make('is_active')->label('Ativo')->boolean(),
                IconColumn::make('highlight')->label('Destaque')->boolean(),
            ])
            ->recordActions([
                Action::make('resync')
                    ->label('Re-sincronizar')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('warning')
                    ->visible(fn (Plan $record): bool => $record->sync_status !== Plan::SYNC_STATUS_SYNCED)
                    ->requiresConfirmation()
                    ->action(fn (Plan $record, AbacatePayProductService $service) => self::sync($record, $service)),
                EditAction::make()
                    ->after(function (Plan $record, AbacatePayProductService $service): void {
                        if (! $record->wasChanged(['name', 'price_cents']) && $record->isSynced()) {
                            return;
                        }

                        self::sync($record, $service);
                    }),
                DeleteAction::make()
                    ->before(fn (Plan $record, AbacatePayProductService $service) => $service->delete($record)),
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

    public static function sync(Plan $plan, AbacatePayProductService $service): void
    {
        try {
            $service->sync($plan);
            Notification::make()->title('Plano sincronizado com a AbacatePay.')->success()->send();
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao sincronizar o plano com a AbacatePay', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'plan_id' => $plan->id,
            ]);

            Notification::make()
                ->title('Falha ao sincronizar')
                ->body($throwable->getMessage())
                ->danger()
                ->send();
        }
    }
}
