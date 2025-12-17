<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Barang;

class LowStockPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static bool $shouldRegisterNavigation = false; 
    protected static ?string $navigationLabel = 'Barang Stok Menipis';
    protected static ?string $slug = 'low-stock';
    protected static string $view = 'filament.pages.low-stock-page';

    public function getLowStockItems()
    {
        // Ambil semua barang dengan stok <= 5
        return Barang::where('jumlah_stok', '<=', 5)->get();
    }
}