<x-filament::page>
    <div class="space-y-4">
        <h2 class="text-2xl font-bold text-warning-600">⚠️ Daftar Barang dengan Stok Menipis</h2>
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-100 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Nama Barang
                    </th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Jumlah Stok
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($this->getLowStockItems() as $barang)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-gray-100">{{ $barang->nama_barang }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-gray-100">{{ $barang->jumlah_stok }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-2 text-center text-sm text-gray-500 dark:text-gray-400">
                            Semua stok masih aman ✅
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-filament::page>