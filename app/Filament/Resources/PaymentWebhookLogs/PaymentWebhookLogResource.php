<?php

declare(strict_types=1);

namespace App\Filament\Resources\PaymentWebhookLogs;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Filament\Resources\PaymentWebhookLogs\Pages\ManagePaymentWebhookLogs;
use App\Models\PaymentWebhookLog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

final class PaymentWebhookLogResource extends Resource
{
    protected static ?string $model = PaymentWebhookLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCommandLine;

    protected static ?string $navigationLabel = 'Logs de webhooks';

    protected static ?string $modelLabel = 'log de webhook';

    protected static ?string $pluralModelLabel = 'logs de webhooks';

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
            ->columns([
                TextColumn::make('gateway')->label('Gateway')->formatStateUsing(fn (PaymentGateway $state): string => $state->label())->wrap()->extraCellAttributes(self::cellAttributes()),
                TextColumn::make('event_type')->label('Evento')->searchable()->wrap()->extraCellAttributes(self::wideCellAttributes()),
                TextColumn::make('status')->label('Status recebido')->formatStateUsing(fn (?PaymentStatus $state): string => $state?->label() ?? 'Não informado')->placeholder('Não informado')->badge()->wrap()->extraCellAttributes(self::cellAttributes()),
                TextColumn::make('external_payment_id')->label('ID externo')->searchable()->copyable()->wrap()->extraCellAttributes(self::wideCellAttributes()),
                IconColumn::make('processed')->label('Processado')->boolean()->extraCellAttributes(self::cellAttributes()),
                TextColumn::make('error_message')->label('Erro')->toggleable()->wrap()->extraCellAttributes(self::wideCellAttributes()),
                TextColumn::make('received_at')->label('Recebido em')->dateTime('d/m/Y H:i:s')->sortable()->wrap()->extraCellAttributes(self::cellAttributes()),
            ])
            ->filters([
                SelectFilter::make('gateway')->label('Gateway')->options(self::enumOptions(PaymentGateway::cases())),
                SelectFilter::make('processed')->label('Processado')->options(['1' => 'Sim', '0' => 'Não']),
            ])
            ->recordActions([
                Action::make('payload')
                    ->label('Ver payload')
                    ->icon(Heroicon::OutlinedCodeBracket)
                    ->modalHeading('Payload JSON')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fechar')
                    ->modalContent(fn (PaymentWebhookLog $record): Factory|View => view('filament.webhook-payload', ['record' => $record])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePaymentWebhookLogs::route('/'),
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

    /**
     * @return array<string, string>
     */
    private static function cellAttributes(): array
    {
        return [
            'class' => 'min-w-[200px] px-4 py-3 align-top',
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function wideCellAttributes(): array
    {
        return [
            'class' => 'min-w-[260px] px-4 py-3 align-top',
        ];
    }
}
