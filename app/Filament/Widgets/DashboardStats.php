<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Barang', Barang::count())
                ->description('Jumlah semua barang')
                ->descriptionColor('success')
                ->extraAttributes([
                    'class' => '
                        bg-gray-900 border border-teal-500 text-teal-400 
                        rounded-2xl p-4 shadow-md 
                        hover:shadow-[0_0_15px_rgba(45,212,191,0.5)] 
                        transition duration-300
                    ',
                ]),

            Stat::make('Barang Masuk', BarangMasuk::count())
                ->description('Total transaksi masuk')
                ->descriptionColor('success')
                ->extraAttributes([
                    'class' => '
                        bg-gray-900 border border-teal-500 text-teal-400 
                        rounded-2xl p-4 shadow-md 
                        hover:shadow-[0_0_15px_rgba(45,212,191,0.5)] 
                        transition duration-300
                    ',
                ]),

            Stat::make('Barang Keluar', BarangKeluar::count())
                ->description('Total transaksi keluar')
                ->descriptionColor('warning')
                ->extraAttributes([
                    'class' => '
                        bg-gray-900 border border-amber-400 text-amber-400 
                        rounded-2xl p-4 shadow-md 
                        hover:shadow-[0_0_15px_rgba(251,191,36,0.5)] 
                        transition duration-300
                    ',
                ]),
        ];
    }
}