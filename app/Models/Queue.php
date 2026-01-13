<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    /**
     * Nama tabel di database (opsional jika nama tabelnya 'queues')
     */
    protected $table = 'queues';

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     * Harus sesuai persis dengan kolom di phpMyAdmin Anda.
     */
    protected $fillable = [
        'nomor_antrian', 
        'sisa_antrian', 
        'estimasi_waktu', 
        'layanan', 
        'status'
    ];

    /**
     * Laravel secara default akan mencari kolom created_at dan updated_at.
     * Karena di database Anda kolom ini ada, biarkan nilai defaultnya true.
     */
    public $timestamps = true;
}