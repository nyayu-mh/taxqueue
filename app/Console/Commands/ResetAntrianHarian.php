<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAntrianHarian extends Command
{
    // Nama perintah yang akan dipanggil
    protected $signature = 'antrian:reset';

    // Deskripsi perintah
    protected $description = 'Menghapus semua data antrian untuk memulai hari yang baru';

    public function handle()
    {
        // Mengosongkan tabel queues dan mereset ID auto_increment ke 1
        DB::table('queues')->truncate();
        
        $this->info('Antrian berhasil direset untuk hari ini!');
    }
}