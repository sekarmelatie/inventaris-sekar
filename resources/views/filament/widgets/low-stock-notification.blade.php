<x-filament::widget>
    <x-filament::card>
        <h2 class="text-lg font-bold mb-4">🔔 Notifikasi Stok Menipis</h2>

        @php
            $lowStockItems = $this->getLowStockItems();
        @endphp

        @if($lowStockItems->isEmpty())
            <p>Tidak ada barang dengan stok menipis saat ini.</p>
        @else
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($lowStockItems as $item)
                    <li>
                        <strong>{{ $item->nama_barang }}</strong> — Stok tersisa: {{ $item->jumlah_stok }}
                    </li>
                @endforeach
            </ul>
        @endif
    </x-filament::card>
</x-filament::widget>