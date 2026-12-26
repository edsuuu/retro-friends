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
                TextColumn::make('name')->label('Nome')->searchable()->sortable()
                    ->description(fn (Plan $record): ?string => $record->isOffSale() ? 'Fora de venda' : null),
                TextColumn::make('price_cents')->label('Preço')->formatStateUsing(fn (int $state): string => 'R$ '.number_format($state / 100, 2, ',', '.'))->sortable(),
                TextColumn::make('duration_days')->label('Duração')->formatStateUsing(fn (?int $state): string => $state ? $state.' dias' : 'Sem expiração'),
                TextColumn::make('photo_limit')->label('Fotos')->numeric(),
                TextColumn::make('sync_status')
                    ->label('Sincronização')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Plan::SYNC_STATUS_SYNCED => 'Sincronizado',
                        Plan::SYNC_STATUS_PENDING => 'Pendente',
                        Plan::SYNC_STATUS_SYNCING => 'Sincronizando',
                        Plan::SYNC_STATUS_FAILED => 'Falhou',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Plan::SYNC_STATUS_SYNCED => 'success',
                        Plan::SYNC_STATUS_PENDING, Plan::SYNC_STATUS_SYNCING => 'warning',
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
                    ->action(self::sync(...)),
                EditAction::make()->using(self::update(...)),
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
     * Nome e preço vão para o produto no gateway. O plano sai de venda na mesma gravação: se a
     * sincronização morrer no meio, ele continua fora de venda e o botão de re-sincronizar já está na tela.
     * O estado vai sempre no UPDATE: save() o deixaria de fora se o plano já tivesse sido lido como Sincronizando.
     *
     * @param  array<string, mixed>  $data
     */
    private static function update(Plan $record, array $data, AbacatePayProductService $service): void
    {
        $record->fill($data);

        if (! $record->isDirty(['name', 'price_cents'])) {
            $record->save();

            return;
        }

        Plan::query()->whereKey($record->id)->update([...$record->getDirty(), 'sync_status' => Plan::SYNC_STATUS_SYNCING]);

        self::sync($record, $service);
    }

    private static function sync(Plan $record, AbacatePayProductService $service): void
    {
        try {
            $service->sync($record);
            Notification::make()->title('Plano sincronizado com a AbacatePay.')->success()->send();
        } catch (Throwable $throwable) {
            Log::channel('daily')->error('[ERRO] falha ao sincronizar o plano com a AbacatePay', [
                'exception' => $throwable,
                'message' => $throwable->getMessage(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'plan_id' => $record->id,
            ]);

            Notification::make()
                ->title('Falha ao sincronizar')
                ->body($throwable->getMessage().' O plano fica fora de venda até sincronizar.')
                ->danger()
                ->send();
        }
    }
}
