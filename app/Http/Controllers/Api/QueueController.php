<?php

namespace App\Http\Controllers\Api; // 1. Pastikan Namespace ini benar

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Queue;
use App\Models\Service;

class QueueController extends Controller
{
    // --- 1. HALAMAN WAJIB PAJAK ---
  public function store(Request $request) 
{
    // 1. Ambil data dari tabel services menggunakan kolom 'nama_layanan'
    $service = \App\Models\Service::where('nama_layanan', $request->layanan)->first();
    if (!$service && stripos($request->layanan, 'Pelaporan') !== false) {
    $kode = 'B';
} else {
    // Gunakan 'kode_huruf' sesuai struktur tabel services
    $kode = $service ? $service->kode_huruf : 'A';
}

    // 2. Hitung nomor urut hari ini di tabel queues (kolom 'layanan')
    $lastQueue = \App\Models\Queue::where('layanan', $request->layanan)
                ->whereDate('created_at', today())
                ->count();

    $nomorAntrian = $kode . '-' . str_pad($lastQueue + 1, 3, '0', STR_PAD_LEFT);

    // 3. Simpan ke database queues sesuai kolom image_c30f2b.png
    \App\Models\Queue::create([
        'layanan'       => $request->layanan,
        'nomor_antrian' => $nomorAntrian,
        'status'        => 'menunggu',
        'sisa_antrian'  => 0,
        'estimasi_waktu'=> 0
    ]);

    return redirect()->back()->with(['success_nomor' => $nomorAntrian, 'jenis_layanan' => $request->layanan]);
}

    // --- 2. HALAMAN PETUGAS ---
    public function petugasIndex() {
        $antrianMenunggu = Queue::where('status', 'menunggu')->orderBy('id', 'asc')->get();
        $antrianDipanggil = Queue::where('status', 'dipanggil')->get();
        return view('petugas_panggil', compact('antrianMenunggu', 'antrianDipanggil'));
    }

    public function panggil($id) {
        $antrian = Queue::findOrFail($id);
        $antrian->update(['status' => 'dipanggil']);
        return redirect()->back();
    }

    // --- 3. HALAMAN PENGATURAN ---
    public function pengaturanIndex() {
        $services = Service::all();
        return view('admin_settings', compact('services'));
    }

    // --- 4. API UNTUK MONITOR & HP ---
    public function checkStatus($nomor_antrian) 
{
    $queue = \App\Models\Queue::where('nomor_antrian', $nomor_antrian)->first();
    
    if (!$queue) {
        return response()->json(['status_saya' => 'batal', 'sisa_menunggu' => 0]);
    }

    $sisa = \App\Models\Queue::where('layanan', $queue->layanan)
                ->where('status', 'menunggu')
                ->where('id', '<', $queue->id)
                ->count();

    return response()->json([
        'status_saya' => strtolower($queue->status),
        'sisa_menunggu' => $sisa
    ]);
}

    public function allStatus() {
    // Daftar layanan harus sama persis dengan 'nama_layanan' di image_c31020.png
    $layananUtama = [
        'Pendaftaran NPWP', 
        'Pelaporan SPT Tahunan', 
        'Aktivasi Coretax', 
        'E-Billing', 
        'Konsultasi'
    ];
    
    $response = [];

    foreach ($layananUtama as $nama) {
        $latest = \App\Models\Queue::where('layanan', $nama)
                    ->where('status', 'dipanggil')
                    ->orderBy('updated_at', 'desc')
                    ->first();

        $response[] = [
            'layanan' => $nama,
            'nomor_antrian' => $latest ? $latest->nomor_antrian : '---',
            'sisa_antrian' => \App\Models\Queue::where('layanan', $nama)->where('status', 'menunggu')->count(),
            'estimasi_waktu' => \App\Models\Queue::where('layanan', $nama)->where('status', 'menunggu')->count() * 15
        ];
    }
    return response()->json(['data' => $response]);
}

public function batalkanAntrian($nomor_antrian)
{
    // Cari antrian yang nomornya sesuai
    $queue = \App\Models\Queue::where('nomor_antrian', $nomor_antrian)->first();

    if ($queue) {
        // Kita ubah statusnya jadi 'batal' agar hilang dari daftar 'menunggu' petugas
        $queue->update(['status' => 'batal']);
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false], 404);
}

public function updateService(Request $request)
{
    // Validasi data yang masuk
    $request->validate([
        'id' => 'required',
        'nama_layanan' => 'required',
        'kode_huruf' => 'required'
    ]);

    // Cari layanan berdasarkan ID
    $service = \App\Models\Service::find($request->id);

    if ($service) {
        $service->update([
            'nama_layanan' => $request->nama_layanan,
            'kode_huruf'   => $request->kode_huruf,
        ]);

        return redirect()->back()->with('success', 'Layanan ' . $request->nama_layanan . ' berhasil diperbarui!');
    }

    return redirect()->back()->with('error', 'Layanan tidak ditemukan.');
}

public function resetAntrian()
{
    try {
        // Menghapus isi tabel dan mereset ID auto_increment ke 1
        \App\Models\Queue::truncate(); 
        
        return redirect()->back()->with('success', 'Database antrian berhasil dikosongkan!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal mereset antrian: ' . $e->getMessage());
    }
}
}