<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Queue; // PINDAHKAN KE SINI (DI LUAR CLASS)

class QueueSeeder extends Seeder
{
    public function run(): void
{
    // Bersihkan data lama
    \App\Models\Queue::truncate(); 

    // Tambahkan Layanan Baru
    $layanan = [
        ['nomor' => 'A-005', 'sisa' => 4, 'waktu' => 20, 'nama' => 'Pendaftaran NPWP'],
        ['nomor' => 'B-012', 'sisa' => 8, 'waktu' => 40, 'nama' => 'Pelaporan SPT'],
        ['nomor' => 'C-003', 'sisa' => 2, 'waktu' => 15, 'nama' => 'Aktivasi Coretax'],
        ['nomor' => 'D-020', 'sisa' => 5, 'waktu' => 10, 'nama' => 'E-Billing'],
        ['nomor' => 'E-002', 'sisa' => 1, 'waktu' => 15, 'nama' => 'Konsultasi'],
        ['nomor' => 'F-010', 'sisa' => 6, 'waktu' => 30, 'nama' => 'Layanan Lainnya'],
    ];

    foreach ($layanan as $item) {
    \App\Models\Queue::create([
        'nomor_antrian' => $item['nomor'],
        'sisa_antrian'  => $item['sisa'],
        'estimasi_waktu' => $item['waktu'],
        'layanan'        => $item['nama'],
        'status'         => 'menunggu'
        ]);
    }
}
}