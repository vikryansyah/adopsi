<?php

namespace App\Filament\Widgets;

use App\Models\Pet;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat; // Pastikan baris ini ada

class PetStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Hewan', Pet::count())
                ->description('Semua hewan di sistem')
                ->color('info'),
            Stat::make('Tersedia', Pet::where('status', 'available')->count())
                ->color('success'),
            Stat::make('Sudah Diadopsi', Pet::where('status', 'adopted')->count())
                ->color('primary'),
        ];
    }
}