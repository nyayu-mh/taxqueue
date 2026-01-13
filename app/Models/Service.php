<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar tidak error MassAssignmentException lagi
    protected $fillable = ['nama_layanan', 'kode_huruf', 'estimasi_menit'];
}