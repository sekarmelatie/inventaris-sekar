<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable= [
        'user_id',
        'periode',
        'total_barang_masuk',
        'total_barang_keluar',
        'total_uang_masuk',
        'total_uang_keluar',
        'tanggal_cetak',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
