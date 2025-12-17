<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakSemua(Request $request)
    {
        // Ambil parameter tanggal dari query string
        $awal = $request->query('awal');
        $akhir = $request->query('akhir');

        // validasi sederhana
        if (! $awal || ! $akhir) {
            abort(400, 'Periode tidak lengkap.');
        }

        // Pastikan format tanggal Y-m-d
        $awalDate  = date('Y-m-d', strtotime($awal));
        $akhirDate = date('Y-m-d', strtotime($akhir));

        // Ambil data berdasarkan kolom tanggal yang ada di modelmu:
        // - BarangMasuk: asumsikan kolom 'tanggal_masuk'
        // - BarangKeluar: asumsikan kolom 'tanggal_keluar'
        $barangMasuk = BarangMasuk::with(['barang', 'supplier'])
            ->whereDate('tanggal_masuk', '>=', $awalDate)
            ->whereDate('tanggal_masuk', '<=', $akhirDate)
            ->get();

        $barangKeluar = BarangKeluar::with(['barang'])
            ->whereDate('tanggal_keluar', '>=', $awalDate)
            ->whereDate('tanggal_keluar', '<=', $akhirDate)
            ->get();

        // Load view PDF (lihat file blade di langkah 4)
        $pdf = Pdf::loadView('laporan.semua', [
            'awal' => $awalDate,
            'akhir' => $akhirDate,
            'barangMasuk' => $barangMasuk,
            'barangKeluar' => $barangKeluar,
        ])->setPaper('a4', 'portrait');

        $filename = "laporan-{$awalDate}-{$akhirDate}.pdf";

        return $pdf->download($filename);
    }
}