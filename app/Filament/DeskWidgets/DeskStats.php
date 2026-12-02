<?php

namespace App\Filament\DeskWidgets;

use App\Models\SaveGoal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Jars', (string) SaveGoal::query()->count())
                ->description('Jarsave records')
                ->color('primary'),
        ];
    }
}
