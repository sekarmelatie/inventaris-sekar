<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Barang;

class LowStockNotification extends Widget
{
    protected static string $view = 'filament.widgets.low-stock-notification';
    protected int|string|array $columnSpan = 'full';

    public function getLowStockItems()
    {
        return Barang::where('jumlah_stok', '<=', 5)->get();
    }

    public function getViewData(): array
    {
        return [
            'lowStockItems' => $this->getLowStockItems(),
        ];
    }
}