<?php

namespace App\Filament\Resources\BarangKeluarResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\BarangKeluarResource;

class CreateBarangKeluar extends CreateRecord
{
    protected static string $resource = BarangKeluarResource::class;
    protected static ?string $title = 'Buat Barang Keluar';
    protected function getCreatedNotification(): ?Notification
    {
        // Matikan notifikasi default “Created”
        return null;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('✅ Data Barang Keluar Berhasil Ditambahkan')
            ->success()
            ->send();
    }
}
