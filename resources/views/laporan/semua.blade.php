<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris ({{ $awal }} s/d {{ $akhir }})</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px; }
        .header { text-align:center; margin-bottom:10px; border-bottom:2px solid #000; padding-bottom:6px; }
        h2 { text-align:center; margin:6px 0; font-size:16px; }
        h3 { margin-top:14px; font-size:13px; }
        table { width:100%; border-collapse:collapse; margin-top:6px; }
        th, td { border:1px solid #333; padding:6px; font-size:11px; }
        th { background:#eee; }
        .small { font-size:10px; }
    </style>
</head>
<body>
    <div class="header">
        <strong>AHASS - Sistem Informasi Inventaris</strong><br>
        <span class="small">Periode: {{ $awal }} s/d {{ $akhir }}</span>
    </div>

    <h3>1. Laporan Barang Masuk</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangMasuk as $bm)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bm->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $bm->supplier->nama_supplier ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($bm->tanggal_masuk)->format('d-m-Y') }}</td>
                    <td class="small">{{ $bm->jumlah_masuk }}</td>
                    <td class="small">{{ number_format($bm->harga_beli,0,',','.') }}</td>
                    <td class="small">{{ number_format($bm->jumlah_masuk * $bm->harga_beli,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="small">Tidak ada data barang masuk pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>2. Laporan Barang Keluar</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangKeluar as $bk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bk->barang->nama_barang ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($bk->tanggal_keluar)->format('d-m-Y') }}</td>
                    <td class="small">{{ $bk->jumlah_keluar }}</td>
                    <td class="small">{{ number_format($bk->harga_jual,0,',','.') }}</td>
                    <td class="small">{{ number_format($bk->jumlah_keluar * $bk->harga_jual,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="small">Tidak ada data barang keluar pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px; text-align:right; font-size:11px;">
        Dicetak: {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>