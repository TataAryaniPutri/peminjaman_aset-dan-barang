<x-app-layout>
    <div x-data="{ currentTab: 'aset' }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between bg-white p-4 shadow rounded-lg border-b-2 border-blue-500">
                <h2 class="font-bold text-xl italic text-blue-800 underline">Inventory System UAS v3.0</h2>
                <div class="flex gap-2 font-bold text-sm">
                    @if(Auth::user()->name == 'Admin1')
                        <button @click="currentTab = 'tambah'" :class="currentTab === 'tambah' ? 'bg-green-600 text-white' : 'bg-gray-100'" class="px-4 py-1 rounded shadow uppercase">Tambah Aset</button>
                    @endif
                    <button @click="currentTab = 'aset'" :class="currentTab === 'aset' ? 'bg-blue-600 text-white' : 'bg-gray-100'" class="px-4 py-1 rounded shadow uppercase">Daftar Aset</button>
                    <button @click="currentTab = 'riwayat'" :class="currentTab === 'riwayat' ? 'bg-blue-600 text-white' : 'bg-gray-100'" class="px-4 py-1 rounded shadow uppercase">Riwayat</button>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-500 text-white p-3 rounded font-bold shadow animate-bounce">{{ session('success') }}</div>
            @endif

            @if(Auth::user()->name == 'Admin1')
            <div x-show="currentTab === 'tambah'" x-cloak class="bg-white p-6 shadow rounded-lg mb-6 border-l-8 border-green-500">
                <h3 class="font-bold mb-4">Master Data: Tambah Aset Baru</h3>
                <form action="{{ route('assets.store') }}" method="POST" class="grid grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="nama_barang" placeholder="Nama Barang" class="border p-2 rounded text-sm" required>
                    <input type="number" name="harga_beli" placeholder="Harga" class="border p-2 rounded text-sm" required>
                    <input type="number" name="stok_awal" placeholder="Stok" class="border p-2 rounded text-sm" required>
                    <button class="bg-green-600 text-white rounded font-bold text-xs uppercase shadow">Simpan</button>
                </form>
            </div>
            @endif

            <div x-show="currentTab === 'aset'" class="space-y-8">
                
                <div class="bg-white p-6 shadow rounded-lg border-t-4 border-blue-600">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 font-bold uppercase">
                            <tr>
                                <th class="p-3 text-left">Nama Barang</th>
                                <th class="p-3 text-center">Status</th>
                                <th class="p-3 text-center">Pinjam</th>
                                <th class="p-3 text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assets as $asset)
                            <tr class="border-b hover:bg-blue-50 transition">
                                <td class="p-3 font-bold">{{ $asset->nama_barang }}</td>
                                <td class="p-3 text-center text-blue-700 font-extrabold text-xl">Tersedia</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('pinjam.barang') }}" method="POST" class="flex gap-2 justify-center">
                                        @csrf
                                        <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                        <input type="number" name="jumlah_pinjam" value="1" class="w-12 border rounded p-1 text-center">
                                        <input type="date" name="rencana_kembali" class="border rounded p-1 text-xs" required>
                                        <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold uppercase shadow">Pinjam</button>
                                    </form>
                                </td>
                                <td class="p-3 text-center">
                                    @if(Auth::user()->name == 'Admin1')
                                    <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Hapus aset ini?')">
                                        @csrf @method('DELETE')
                                        <button class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold shadow uppercase">Hapus</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white p-6 shadow rounded-lg border-l-8 border-yellow-500">
                    <h3 class="font-bold mb-4 text-yellow-700 uppercase italic">Proses Pengembalian & Denda (Rp 5.000/Hari)</h3>
                    <table class="w-full text-sm border-collapse">
                        <thead class="bg-yellow-50 font-bold uppercase">
                            <tr class="border-b">
                                <th class="p-3 text-left">Barang Dipinjam</th>
                                <th class="p-3 text-center">Status / Denda</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                // Memperbaiki Query agar hanya menampilkan yang belum kembali
                                $pinjaman = DB::table('transactions')
                                            ->join('assets', 'transactions.asset_id', '=', 'assets.id')
                                            ->select('transactions.*', 'assets.nama_barang')
                                            ->where('transactions.tipe', 'keluar')
                                            ->whereNull('transactions.aktual_kembali')
                                            ->get(); 
                            @endphp
                            @foreach($pinjaman as $t)
                            <tr class="border-b">
                                <td class="p-3 font-bold text-gray-700 uppercase">{{ $t->nama_barang }} ({{ $t->jumlah }} Unit)</td>
                                <td class="p-3 text-center">
                                    @php
                                        // Menghitung denda secara real-time
                                        $time_deadline = strtotime($t->rencana_kembali);
                                        $time_sekarang = strtotime(date('Y-m-d'));
                                        $diff_hari = ($time_sekarang - $time_deadline) / 86400; 
                                        $hari_telat = floor($diff_hari);
                                    @endphp
                                    
                                    @if($hari_telat > 0)
                                        <div style="background-color: #fee2e2; color: #b91c1c; border: 2px solid #ef4444; padding: 5px; border-radius: 5px; font-weight: bold;">
                                            TERLAMBAT {{ (int)$hari_telat }} HARI <br>
                                            Rp {{ number_format($hari_telat * 5000) }}
                                        </div>
                                    @else
                                        <span class="text-green-600 font-bold italic">Tepat Waktu</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('kembalikan.barang', $t->id) }}" method="POST">
                                        @csrf
                                        <button class="bg-yellow-500 text-white px-4 py-1 rounded font-bold uppercase text-xs shadow-md">Kembalikan</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="currentTab === 'riwayat'" x-cloak class="bg-white p-6 shadow rounded-lg border-l-8 border-gray-800">
                <h3 class="font-bold mb-4 text-gray-700 italic underline">Audit Trail (Pilar Security)</h3>
                <table class="w-full text-xs">
                    <thead class="bg-gray-100 font-bold uppercase">
                        <tr>
                            <th class="p-2 text-left">User</th>
                            <th class="p-2 text-left">Aksi</th>
                            <th class="p-2 text-left">Deskripsi</th>
                            <th class="p-2 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            // Admin1 melihat semua log, termasuk dari Postman
                            $logs = DB::table('activity_logs')->orderBy('created_at', 'desc')->get(); 
                        @endphp
                        @foreach($logs as $log)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-2 font-bold text-blue-600 uppercase">{{ $log->user }}</td>
                            <td class="p-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $log->action == 'PINJAM' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-2 text-gray-600 font-medium italic">{{ $log->description }}</td>
                            <td class="p-2 text-right text-gray-400 italic">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>