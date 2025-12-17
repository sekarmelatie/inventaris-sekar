<?php

namespace App\Filament\Resources\BarangMasukResource\Pages;

use Filament\Actions;
use App\Models\Barang;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\BarangMasukResource;

class CreateBarangMasuk extends CreateRecord
{
    protected static string $resource = BarangMasukResource::class;
    protected static ?string $title = 'Buat Barang Masuk';

    protected function getCreatedNotification(): ?Notification
    {
        // Matikan notifikasi default “Created”
        return null;
    }
    protected function afterCreate(): void
    {
        $barangMasuk = $this->record; 
        $barang = Barang::find($barangMasuk->barang_id);

        if ($barang) {
            $barang->jumlah_stok += $barangMasuk->jumlah_masuk;
            $barang->save();
        
            $barang->harga_beli = $barangMasuk->harga_beli;
            $barang->save();
        }
        
        Notification::make()
            ->title('Data Barang Masuk Berhasil Ditambahkan')
            ->success()
            ->send();
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
