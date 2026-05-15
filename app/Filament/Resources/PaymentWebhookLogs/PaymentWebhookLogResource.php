<?php

declare(strict_types=1);

namespace App\Filament\Resources\PaymentWebhookLogs;

use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Filament\Resources\PaymentWebhookLogs\Pages\ManagePaymentWebhookLogs;
use App\Models\PaymentWebhookLog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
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
                TextColumn::make('gateway')->label('Gateway')->formatStateUsing(fn (PaymentGateway $state): string => $state->label()),
                TextColumn::make('event_type')->label('Evento')->searchable(),
                TextColumn::make('status')->label('Status recebido')->formatStateUsing(fn (?PaymentStatus $state): string => $state?->label() ?? '-')->badge(),
                TextColumn::make('external_payment_id')->label('ID externo')->searchable()->copyable(),
                IconColumn::make('processed')->label('Processado')->boolean(),
                TextColumn::make('error_message')->label('Erro')->limit(40)->toggleable(),
                TextColumn::make('received_at')->label('Recebido em')->dateTime('d/m/Y H:i:s')->sortable(),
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
                    ->modalContent(fn (PaymentWebhookLog $record): Factory|View => view('filament.webhook-payload', ['record' => $record])),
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
}
