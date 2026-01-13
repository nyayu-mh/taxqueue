<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Petugas - KPP Kayu Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        // FUNGSI REFRESH OTOMATIS
        function autoRefresh() {
            // Cek apakah ada pesan sukses (notifikasi kuning/hijau)
            // Jika ada pesan sukses, jangan refresh dulu agar petugas bisa baca
            var successMessage = document.getElementById('success-message');
            
            if (!successMessage) {
                console.log("Refreshing page...");
                window.location.reload(true); // Memaksa refresh dari server
            } else {
                console.log("Refresh tertunda karena ada pesan sukses.");
            }
        }

        // Jalankan fungsi autoRefresh setiap 5 detik (5000 milidetik)
        setInterval(autoRefresh, 5000);
    </script>
</head>
<body class="bg-slate-100 p-4 md:p-10">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-900">Panel Petugas</h1>
                <p class="text-slate-500 font-medium italic">
                    Status: <span class="text-green-600 font-bold">Auto-Sync Aktif</span> 
                    (Update otomatis dalam 5 detik)
                </p>
            </div>
            <div class="bg-blue-600 text-white px-8 py-4 rounded-2xl shadow-lg text-center">
                <span class="text-xs uppercase font-bold tracking-widest block mb-1">Total Menunggu</span>
                <span class="text-4xl font-black">{{ $antrianMenunggu->count() }}</span>
            </div>
        </div>
        
        @if(session('success'))
            <div id="success-message" class="bg-green-500 text-white p-5 rounded-xl mb-6 shadow-lg flex justify-between items-center">
                <span class="font-bold text-lg">✅ {{ session('success') }}</span>
                <button onclick="window.location.href='/petugas'" class="bg-white/20 px-3 py-1 rounded-lg font-bold">Tutup & Aktifkan Refresh</button>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-5 uppercase text-sm tracking-wider">Nomor Antrian</th>
                        <th class="p-5 uppercase text-sm tracking-wider">Layanan</th>
                        <th class="p-5 uppercase text-sm tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antrianMenunggu as $a)
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="p-6">
                            <span class="text-5xl font-black text-blue-900">{{ $a->nomor_antrian }}</span>
                        </td>
                        <td class="p-6">
                            <p class="text-xl font-bold text-slate-700">{{ $a->layanan }}</p>
                            <p class="text-sm text-slate-400 font-medium italic">Masuk pada: {{ $a->created_at->format('H:i:s') }}</p>
                        </td>
                        <td class="p-6 text-center">
                            <form action="{{ route('petugas.panggil', $a->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-blue-900 font-black py-4 px-10 rounded-2xl shadow-md transform active:scale-95 transition-all text-lg">
                                    PANGGIL SEKARANG
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-24 text-center">
                            <div class="opacity-30">
                                <span class="text-7xl">📢</span>
                                <p class="text-2xl font-bold text-slate-500 mt-4">Belum Ada Antrian Baru</p>
                                <p class="text-slate-400">Halaman akan otomatis memunculkan data saat pendaftar masuk.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-6 p-4 bg-red-50 border border-red-100 rounded-2xl">
    <h3 class="text-red-800 font-bold mb-2 text-sm">Zona Bahaya</h3>
    <p class="text-red-600 text-xs mb-4">Klik tombol di bawah untuk menghapus semua antrian hari ini dan memulai nomor dari 1 lagi.</p>
    
    <form action="{{ route('antrian.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MERESET SEMUA antrian? Tindakan ini tidak bisa dibatalkan.');">
        @csrf
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-xl font-bold text-sm transition shadow-lg shadow-red-200">
            RESET NOMOR ANTRIAN
        </button>
    </form>
</div>

        </div>
        
        <footer class="mt-10 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
            &copy; 2024 KPP PRATAMA KAYU AGUNG - SISTEM ANTRIAN
        </footer>
    </div>
</body>
</html>