<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian KPP Pratama Kayu Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .bg-djp { background-color: #003366; }
        .text-djp { color: #003366; }
        .animate-fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="bg-slate-100 min-h-screen pb-20">

    <nav class="bg-djp p-4 shadow-lg text-center sticky top-0 z-50">
        <h1 class="text-white font-bold text-lg uppercase tracking-wider">KPP Pratama Kayu Agung</h1>
    </nav>

    <div class="max-w-md mx-auto p-6">
        
        <div id="view-monitoring" class="hidden space-y-6 animate-fade-in">
            <div class="bg-white rounded-3xl shadow-2xl p-6 border-t-8 border-yellow-400">
                <div id="daftar-antrian-saya">
                    </div>
            </div>

            <button onclick="showFormAmbil()" class="w-full bg-white border-2 border-dashed border-slate-300 text-slate-500 font-bold py-4 rounded-2xl shadow-sm">
                + Ambil Layanan Lain
            </button>

            <div class="bg-white rounded-3xl shadow-xl p-6 border-b-8 border-djp">
                <h3 class="text-djp font-bold text-[10px] uppercase mb-4 text-center tracking-widest">Pantauan Loket Terkini</h3>
                <div id="live-monitor" class="grid grid-cols-2 gap-3">
                    </div>
            </div>
        </div>

        <div id="view-ambil-nomor" class="hidden animate-fade-in">
            <div class="bg-white rounded-3xl shadow-xl p-8">
                <h2 class="text-2xl font-black text-djp mb-6 text-center">Pilih Layanan</h2>
                <form action="{{ route('antrian.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @foreach(['Pendaftaran NPWP', 'Pelaporan SPT', 'Aktivasi Coretax', 'E-Billing', 'Konsultasi'] as $layanan)
                    <button type="submit" name="layanan" value="{{ $layanan }}" 
                        class="w-full text-left p-5 rounded-2xl border-2 border-slate-100 hover:bg-blue-50 flex justify-between items-center transition shadow-sm group">
                        <span class="font-bold text-slate-700 group-hover:text-djp">{{ $layanan }}</span>
                        <span class="text-slate-300 group-hover:translate-x-1 transition-transform">➜</span>
                    </button>
                    @endforeach
                </form>
                <button id="btn-back" onclick="inisialisasiTampilan()" class="hidden w-full mt-6 text-slate-400 font-bold text-xs uppercase tracking-tighter">
                    Kembali ke Antrian Saya
                </button>
            </div>
        </div>
    </div>

    <div class="fixed bottom-6 right-6 z-[100]">
        <button onclick="toggleChat()" class="bg-yellow-400 p-4 rounded-full shadow-2xl hover:scale-110 transition-all border-4 border-white flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-djp" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
        </button>
    </div>

    <div id="chat-window" class="hidden fixed bottom-24 right-6 w-80 bg-white rounded-3xl shadow-2xl z-[100] border border-slate-200 overflow-hidden flex flex-col">
        <div class="bg-djp p-4 text-white font-bold flex justify-between items-center text-xs uppercase">
            <span>Tanya Pajak (AI)</span>
            <button onclick="toggleChat()" class="hover:text-yellow-400 font-bold">✕</button>
        </div>
        <div id="chat-content" class="h-80 overflow-y-auto p-4 space-y-4 bg-slate-50 flex flex-col text-[11px]">
            <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm border border-slate-100 w-[85%] text-slate-700">
                Halo! Saya AI asisten KPP Kayu Agung. Ada yang bisa saya bantu?
            </div>
        </div>
        <div class="p-3 bg-white border-t">
            <input id="chat-input" type="text" placeholder="Ketik pesan & Enter..." class="w-full p-3 bg-slate-100 rounded-xl outline-none focus:ring-2 focus:ring-yellow-400 text-xs">
        </div>
    </div>

    <script>
    // --- 1. INISIALISASI DATA ---
    const lastReset = localStorage.getItem('last_reset_date');
    const today = new Date().toLocaleDateString('id-ID');

    if (lastReset !== today) {
        localStorage.clear();
        localStorage.setItem('last_reset_date', today);
    }

    let daftarAntrian = JSON.parse(localStorage.getItem('my_queues')) || [];
    let sudahNotifPersiapan = {}; 

    // Menangkap session dari Laravel
    const sessionNomor = "{{ session('success_nomor') }}";
    const sessionLayanan = "{{ session('jenis_layanan') }}";

    if (sessionNomor && sessionNomor !== "") {
        if (!daftarAntrian.find(q => q.nomor === sessionNomor)) {
            daftarAntrian.push({ nomor: sessionNomor, layanan: sessionLayanan });
            localStorage.setItem('my_queues', JSON.stringify(daftarAntrian));
        }
    }

    // --- 2. LOGIKA TAMPILAN ---
    function inisialisasiTampilan() {
        const viewMonitoring = document.getElementById('view-monitoring');
        const viewAmbil = document.getElementById('view-ambil-nomor');

        if (daftarAntrian.length > 0) {
            viewMonitoring.classList.remove('hidden');
            viewAmbil.classList.add('hidden');
            renderDaftarAntrian();
        } else {
            viewAmbil.classList.remove('hidden');
            viewMonitoring.classList.add('hidden');
        }
    }

    function showFormAmbil() {
        document.getElementById('view-monitoring').classList.add('hidden');
        document.getElementById('view-ambil-nomor').classList.remove('hidden');
        if(daftarAntrian.length > 0) {
            document.getElementById('btn-back').classList.remove('hidden');
        }
    }

    function renderDaftarAntrian() {
        const container = document.getElementById('daftar-antrian-saya');
        if (!container) return;

        container.innerHTML = '<h3 class="text-djp font-bold text-xs uppercase mb-4 tracking-wider text-center">Antrian Aktif Saya:</h3>';
        
        daftarAntrian.forEach(q => {
            container.innerHTML += `
                <div id="card-${q.nomor}" class="bg-blue-50 rounded-2xl p-5 border-l-4 border-djp mb-4 shadow-sm">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase leading-none mb-1">${q.layanan}</p>
                            <p class="text-3xl font-black text-djp">${q.nomor}</p>
                        </div>
                        <div class="text-right">
                            <button onclick="batalkanAntrian('${q.nomor}')" class="text-[9px] bg-red-100 text-red-600 px-3 py-1 rounded-full font-bold mb-3 shadow-sm">BATAL</button>
                            <p id="sisa-${q.nomor}" class="text-[10px] font-bold text-blue-600 animate-pulse uppercase">Menghitung...</p>
                        </div>
                    </div>
                </div>`;
        });
    }

    // --- 4. SINKRONISASI API (UTUH & STABIL) ---
        async function syncStatus() {
            let adaPerubahan = false;
            let daftarValid = [];

            // A. Cek Status Antrian Saya
            for (const q of daftarAntrian) {
                try {
                    const res = await fetch(`/api/check-status/${q.nomor}`);
                    const data = await res.json();
                    
                   if (data.status_saya === 'menunggu') {
    daftarValid.push(q);
    
    const elSisa = document.getElementById(`sisa-${q.nomor}`);
    if (elSisa) {
        elSisa.innerText = `${data.sisa_menunggu} orang lagi`;
        elSisa.classList.remove('animate-pulse');
        
        // --- LOGIKA NOTIFIKASI BERSIAP (Sisa 2, 1, atau 0 orang di depan) ---
        // Jika sisa_menunggu adalah 2, artinya ada 2 orang lagi sebelum giliran Anda
        if (data.sisa_menunggu <= 2 && data.sisa_menunggu > 0) {
            
            // Cek apakah nomor ini sudah pernah dikasih notif bersiap? 
            // Agar HP tidak teriak-teriak setiap 5 detik
            if (!sudahNotifPersiapan[q.nomor]) {
                
                // 1. Suara HP
                playVoice(`Nomor antrian ${q.nomor}, mohon bersiap. Dua nomor lagi menuju giliran Anda.`);
                
                // 2. Notifikasi Visual (SweetAlert Toast)
                Swal.fire({
                    title: 'Mohon Bersiap!',
                    text: `Nomor ${q.nomor} sebentar lagi dipanggil (Sisa ${data.sisa_menunggu} orang).`,
                    icon: 'info',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 6000,
                    timerProgressBar: true
                });

                // 3. Tandai agar tidak notif lagi untuk nomor ini
                sudahNotifPersiapan[q.nomor] = true;
            }
        }
    }

                    } else if (data.status_saya === 'dipanggil') {
                        adaPerubahan = true;
                        playVoice(`Giliran Anda. Nomor ${q.nomor}, silakan ke loket.`);
                        Swal.fire({ 
                            title: 'Giliran Anda!', 
                            text: `Nomor ${q.nomor} sedang dipanggil.`, 
                            icon: 'success' 
                        });
                    } else {
                        adaPerubahan = true;
                    }
                } catch (err) { 
                    console.error("Gagal sinkron nomor: " + q.nomor); 
                }
            }

            // B. Update Data Jika Ada Panggilan/Pembatalan
            if (adaPerubahan) {
            // Update variabel utama dengan daftar yang baru (yang isinya cuma yang masih 'menunggu')
            daftarAntrian = daftarValid;
            
            // Simpan ke memori HP agar saat di-refresh tidak muncul lagi
            localStorage.setItem('my_queues', JSON.stringify(daftarAntrian));
            
            // Gambar ulang tampilan
            renderDaftarAntrian();
            
            // Jika semua antrian sudah habis/dipanggil, balik ke layar ambil nomor
            if (daftarAntrian.length === 0) {
                inisialisasiTampilan();
            }
        }

            // C. Sinkronisasi Pantauan Loket (Live Monitor)
            fetch('/api/all-status')
                .then(res => res.json())
                .then(data => {
                    const liveMonitor = document.getElementById('live-monitor');
                    if (liveMonitor && data.data) {
                        liveMonitor.innerHTML = data.data.map(item => `
                            <div class="bg-slate-50 p-2 rounded-xl border border-slate-100 text-center shadow-inner">
                                <p class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">${item.layanan}</p>
                                <p class="text-lg font-black text-djp tracking-tighter">${item.nomor_antrian}</p>
                            </div>`).join('');
                    }
                })
                .catch(err => console.error("Gagal sinkron monitor"));
        }

        // --- 5. FUNGSI PEMBANTU ---
        function playVoice(teks) {
            const msg = new SpeechSynthesisUtterance(teks);
            msg.lang = 'id-ID';
            window.speechSynthesis.speak(msg);
        }

        async function batalkanAntrian(nomor) {
    const result = await Swal.fire({
        title: 'Batalkan Antrian?',
        text: `Nomor ${nomor} akan dihapus dari sistem.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Batalkan'
    });

    if (result.isConfirmed) {
        try {
            // Panggil API yang sudah kita ganti namanya
            const response = await fetch(`/api/batalkan-antrian/${nomor}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            if (response.ok) {
                // Hapus dari memori HP
                daftarAntrian = daftarAntrian.filter(q => q.nomor !== nomor);
                localStorage.setItem('my_queues', JSON.stringify(daftarAntrian));
                
                // Refresh tampilan agar kartu hilang
                inisialisasiTampilan();

                Swal.fire({
                    title: 'Berhasil',
                    text: 'Antrian telah dibatalkan',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        } catch (error) {
            console.error("Gagal membatalkan:", error);
            Swal.fire('Error', 'Gagal menghubungi server', 'error');
        }
    }
}

        function toggleChat() {
            document.getElementById('chat-window').classList.toggle('hidden');
        }

        // --- 6. JALANKAN SISTEM ---
        inisialisasiTampilan();
        setInterval(syncStatus, 5000); // Sinkronisasi setiap 5 detik
</script>
</body>
</html>