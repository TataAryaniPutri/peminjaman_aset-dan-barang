<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Tambahkan ini agar Laravel mengizinkan data masuk ke kolom-kolom berikut
    protected $fillable = [
        'asset_id',
        'tipe',
        'jumlah',
        'rencana_kembali',
        'aktual_kembali',
        'denda'
    ];

    // Relasi ke Asset agar tidak Error 500 saat ambil nama barang
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}