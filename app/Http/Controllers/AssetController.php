<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller {
    
    public function index() {
        $assets = DB::table('assets')->get();
        return view('dashboard', compact('assets'));
    }

    public function pinjamBarang(Request $request) {
        $request->validate([
            'asset_id' => 'required', 
            'jumlah_pinjam' => 'required|integer|min:1', 
            'rencana_kembali' => 'required|date'
        ]);

        // SIMPAN TRANSAKSI
        DB::table('transactions')->insert([
            'asset_id' => $request->asset_id,
            'tipe' => 'keluar',
            'jumlah' => $request->jumlah_pinjam,
            'rencana_kembali' => $request->rencana_kembali,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // SIMPAN LOG AKTIVITAS (Agar muncul di Riwayat)
        DB::table('activity_logs')->insert([
            'user' => Auth::check() ? Auth::user()->name : 'Sistem/Postman',
            'action' => 'PINJAM',
            'description' => "Meminjam unit barang ID " . $request->asset_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->wantsJson() || $request->is('pinjam-barang')) {
            return response()->json(['status' => 'success', 'message' => 'Data Berhasil Masuk!'], 200);
        }

        return back()->with('success', 'Peminjaman berhasil!');
    }

    public function kembalikanBarang(Request $request, $id) {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        if (!$transaction) return back();

        DB::table('transactions')->where('id', $id)->update([
            'aktual_kembali' => now(),
            'updated_at' => now(),
        ]);

        DB::table('activity_logs')->insert([
            'user' => Auth::check() ? Auth::user()->name : 'Sistem/Postman',
            'action' => 'KEMBALI',
            'description' => "Mengembalikan barang transaksi ID " . $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan!');
    }
}