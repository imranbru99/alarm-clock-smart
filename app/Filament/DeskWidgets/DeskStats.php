<?php

namespace App\Filament\DeskWidgets;

use App\Models\WakeAlarm;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Alarms', (string) WakeAlarm::query()->count())
                ->description('Wake records')
                ->color('primary'),
        ];
    }
}
