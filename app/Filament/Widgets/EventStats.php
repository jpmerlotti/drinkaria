<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $activeEvent = \App\Models\Event::where('is_active', true)->first();

        if (! $activeEvent) {
            return [];
        }

        $guestCount = $activeEvent->guests()->count();
        $totalCost = $activeEvent->total_cost;
        $splitCost = $guestCount > 0 ? $totalCost / $guestCount : 0;

        return [
            Stat::make('Convidados Confirmados', $guestCount)
                ->icon('heroicon-o-users'),
            Stat::make('Investimento Total', 'R$ ' . number_format($totalCost, 2, ',', '.'))
                ->icon('heroicon-o-banknotes'),
            Stat::make('Rateio por Pessoa', 'R$ ' . number_format($splitCost, 2, ',', '.'))
                ->description('Valor a ser pago por convidado')
                ->color('success')
                ->icon('heroicon-o-receipt-percent'),
        ];
    }
}
