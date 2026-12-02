<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupportTicket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tickets', (string) SupportTicket::query()->count())
                ->description('Ticketdesk records')
                ->color('primary'),
        ];
    }
}
