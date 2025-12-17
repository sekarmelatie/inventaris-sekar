<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'tanggal_keluar',
        'jumlah_keluar',
        'harga_jual',
        'total_harga',
    ];

    protected static function booted()
    {
        static::created(function ($barangKeluar) {
            $barang = $barangKeluar->barang;
            if ($barang) {
                $barang->jumlah_stok -= $barangKeluar->jumlah_keluar;

                
                if ($barang->jumlah_stok < 0) {
                    $barang->jumlah_stok = 0;
                }
                
                $barang->harga_jual = $barangKeluar->harga_jual;

                $barang->save();

            }
        });

        static::creating(function ($barangKeluar) {
        $barangKeluar->total_harga = $barangKeluar->jumlah_keluar * $barangKeluar->harga_jual;
    });
    }
    
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
