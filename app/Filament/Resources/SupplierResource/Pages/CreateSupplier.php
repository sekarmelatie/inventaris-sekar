<?php

namespace App\Filament\Resources\SupplierResource\Pages;

use App\Filament\Resources\SupplierResource;
use Filament\Notifications\Notification;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSupplier extends CreateRecord
{
    protected static string $resource = SupplierResource::class;
    protected static ?string $title = 'Buat Supplier';
    protected function getCreatedNotification(): ?Notification
    {
        // Override bawaan Filament supaya gak muncul "Created"
        return null;
    }
    protected function afterCreate(): void
    {
        // ✅ tampilkan notifikasi sukses
        Notification::make()
            ->title('Data Supplier Berhasil Ditambahkan')
            ->success()
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
