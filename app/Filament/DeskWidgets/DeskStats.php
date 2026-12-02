<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupportLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Support log', (string) SupportLog::query()->count())
                ->description('Supportlog records')
                ->color('primary'),
        ];
    }
}
