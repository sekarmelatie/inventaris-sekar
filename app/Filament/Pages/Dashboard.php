<?php

namespace App\Filament\Pages;

use App\Models\Barang;
use App\Filament\Widgets\DashboardStats;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use App\Filament\Widgets\LowStockNotification;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Actions;
class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = null;
    protected static ?int $navigationSort = -10;

    public function getWidgets(): array
    {
        return [
            DashboardStats::class,
            LowStockNotification::class,
        ];
    }

    public function mount(): void
    {
        // Ambil barang dengan stok di bawah batas minimum (misal <= 5)
        $lowStockItems = Barang::where('jumlah_stok', '<=', 5)->get();

        // Kalau ada barang yang stoknya menipis, tampilkan notifikasi pop-up
        if ($lowStockItems->count() > 0) {
            $itemList = $lowStockItems->pluck('nama_barang')->implode(', ');

            Notification::make()
                ->title('⚠️ Peringatan Stok Menipis')
                ->body("Barang berikut stoknya hampir habis: {$itemList}")
                ->warning()
                ->persistent() // Supaya gak langsung hilang
                ->actions([
                    Action::make('Lihat Detail')
                        ->button()
                        ->url(route('filament.admin.pages.low-stock')), // nanti kita buat page ini
                ])
                ->send();
        }
    }
    
        protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetakLaporan')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->modalHeading('Cetak Laporan Inventaris')
                ->modalSubmitActionLabel('Cetak PDF')
                ->form([
                    Forms\Components\DatePicker::make('tanggal_awal')
                        ->label('Tanggal Awal')
                        ->required(),
                    Forms\Components\DatePicker::make('tanggal_akhir')
                        ->label('Tanggal Akhir')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $awal  = $data['tanggal_awal'];
                    $akhir = $data['tanggal_akhir'];

                    return redirect()->to(
                        route('laporan.semua', [
                            'awal'  => $awal,
                            'akhir' => $akhir
                        ])
                    );
                }),
        ];
    }
}