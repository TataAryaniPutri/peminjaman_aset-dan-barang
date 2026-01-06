<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model {
    protected $fillable = ['nama_barang', 'harga_beli'];

    // LOGIKA STOK OTOMATIS: Stok = (Total Masuk) - (Total Pinjam yang Belum Kembali)
    public function getStokAttribute() {
        // Ambil saldo awal (tipe masuk)
        $masuk = Transaction::where('asset_id', $this->id)->where('tipe', 'masuk')->sum('jumlah');
        
        // Ambil jumlah yang sedang dipinjam (tipe keluar & aktual_kembali masih NULL)
        $keluar = Transaction::where('asset_id', $this->id)
                    ->where('tipe', 'keluar')
                    ->whereNull('aktual_kembali') 
                    ->sum('jumlah');

        return $masuk - $keluar;
    }
}