<?php

namespace App\Filament\DeskWidgets;

use App\Models\FinishedWork;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Done', (string) FinishedWork::query()->count())
                ->description('Donelog records')
                ->color('primary'),
        ];
    }
}
