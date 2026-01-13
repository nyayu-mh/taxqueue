<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('kode_huruf');
            $table->integer('estimasi_menit')->default(15);
            $table->timestamps();
        }); // <-- Pastikan ada titik koma di sini
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
}; // <-- Dan pastikan ada titik koma di penutup kelas ini