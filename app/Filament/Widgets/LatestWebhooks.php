<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\PaymentWebhookLog;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

final class LatestWebhooks extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Últimos webhooks recebidos')
            ->query(fn (): Builder => PaymentWebhookLog::query()->latest('received_at')->limit(8))
            ->columns([
                TextColumn::make('gateway')->label('Gateway'),
                TextColumn::make('event_type')->label('Evento')->limit(32),
                TextColumn::make('external_payment_id')->label('ID externo')->limit(24),
                IconColumn::make('processed')->label('Processado')->boolean(),
                TextColumn::make('received_at')->label('Recebido')->since(),
            ]);
    }
}
