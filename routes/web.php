<?php

use App\Http\Controllers\Api\QueueController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;

// Gunakan ServiceController khusus untuk urusan pengaturan
Route::post('/admin/layanan/update', [ServiceController::class, 'update'])->name('layanan.update');

// Ambil Antrian
Route::get('/ambil-antrian', function () { return view('ambil_antrian'); });
Route::post('/antrian/store', [QueueController::class, 'store'])->name('antrian.store');

// Petugas & Pengaturan
Route::get('/petugas', [QueueController::class, 'petugasIndex'])->name('petugas.index');
Route::post('/petugas/panggil/{id}', [QueueController::class, 'panggil'])->name('petugas.panggil');
Route::get('/admin/settings', [QueueController::class, 'pengaturanIndex'])->name('admin.settings');

// Jalur Data (API)
Route::get('/api/check-status/{nomor}', [QueueController::class, 'checkStatus']);
Route::get('/api/all-status', [QueueController::class, 'allStatus']);

// Tambahkan ini di routes/web.php
Route::post('/admin/reset-antrian', [QueueController::class, 'resetAntrian'])->name('antrian.reset');