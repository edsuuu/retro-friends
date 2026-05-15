<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Models\CoupleSite;
use App\Models\Payment;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class AdminStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $approvedPayments = Payment::query()->where('status', PaymentStatus::Approved)->count();
        $pendingPayments = Payment::query()->where('status', PaymentStatus::Pending)->count();
        $revenue = Payment::query()->where('status', PaymentStatus::Approved)->sum('amount_cents');

        return [
            Stat::make('Total de usuários', User::query()->count())->icon(Heroicon::OutlinedUserGroup),
            Stat::make('Páginas criadas', CoupleSite::query()->count())->icon(Heroicon::OutlinedBookOpen),
            Stat::make('Pagamentos aprovados', $approvedPayments)->icon(Heroicon::OutlinedCheckCircle),
            Stat::make('Pagamentos pendentes', $pendingPayments)->icon(Heroicon::OutlinedClock),
            Stat::make('Receita total', 'R$ '.number_format($revenue / 100, 2, ',', '.'))->icon(Heroicon::OutlinedCurrencyDollar),
        ];
    }
}
