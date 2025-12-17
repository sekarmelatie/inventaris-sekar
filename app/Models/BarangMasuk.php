<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'tanggal_masuk',
        'jumlah_masuk',
        'harga_beli',
        'total_harga',
        'supplier_id',
    ];
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    protected static function booted()
    {
        static::creating(function ($barangMasuk) {
        $barangMasuk->total_harga = $barangMasuk->jumlah_masuk * $barangMasuk->harga_beli;
        });
    }
}
