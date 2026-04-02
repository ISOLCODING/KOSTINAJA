<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Booking;
use App\Models\Kost;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('32 new this month')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            Stat::make('Active Kosts', Kost::where('status', 'active')->count())
                ->description('5 pending approval')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
            Stat::make('Total Revenue', 'Rp' . number_format(Booking::where('status', 'confirmed')->sum('final_price'), 0, ',', '.'))
                ->description('Overall earnings')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}
