<?php

namespace App\Filament\Widgets;

use App\Models\Pet; // Import model Pet agar bisa menghitung data
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PetStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            // Statistik 1: Total semua hewan yang terdaftar di PawsAdops
            Stat::make('Total Hewan', Pet::count())
                ->description('Semua hewan di sistem')
                ->descriptionIcon('heroicon-m-home')
                ->color('info'),

            // Statistik 2: Hewan yang masih tersedia (available)
            Stat::make('Tersedia', Pet::where('status', 'available')->count())
                ->description('Siap untuk diadopsi')
                ->descriptionIcon('heroicon-m-heart')
                ->color('success'),

            // Statistik 3: Hewan yang sudah berhasil diadopsi
            Stat::make('Berhasil Diadopsi', Pet::where('status', 'adopted')->count())
                ->description('Sudah menemukan rumah baru')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('primary'),
        ];
    }
}